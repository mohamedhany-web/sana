<?php

namespace App\Http\Controllers;

use App\Models\ClassroomMeeting;
use App\Models\CourseSection;
use App\Models\LiveSession;
use App\Services\LiveKit\LiveKitRoomService;
use Agence104\LiveKit\RoomServiceClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livekit\TrackSource;
use Throwable;

/**
 * تحكم المعلم في الغرفة من السيرفر (مش من المتصفح):
 * كتم مايك/كاميرا مشارك، إيقاف مشاركة شاشته، إخراجه، أو كتم الكل.
 * الصلاحية: صاحب الغرفة فقط (نفس قواعد إصدار توكن HOST).
 */
class LiveKitModerationController extends Controller
{
    protected const ACTIONS = ['mute_audio', 'mute_video', 'stop_screen', 'remove', 'mute_all_audio'];

    public function __construct(protected LiveKitRoomService $rooms) {}

    public function classroomMeeting(Request $request, ClassroomMeeting $meeting): JsonResponse
    {
        $user = Auth::user();
        abort_unless($user, 401);
        abort_if($meeting->ended_at, 422, __('انتهى هذا الاجتماع.'));

        $meeting->loadMissing('user');
        $isOwner = (int) $meeting->user_id === (int) $user->id;
        $isStaffAdmin = in_array((string) ($user->role ?? ''), ['super_admin', 'admin'], true)
            || (method_exists($user, 'isEmployee') && $user->isEmployee());
        $isAdminHosted = (bool) data_get($meeting->settings, 'hosted_by_admin', false)
            || ($meeting->user && (
                in_array((string) ($meeting->user->role ?? ''), ['super_admin', 'admin'], true)
                || (bool) $meeting->user->is_employee
            ));
        abort_unless($isOwner || ($isStaffAdmin && $isAdminHosted), 403);

        return $this->moderate($request, $this->rooms->forMeeting($meeting), 'user:'.$user->id);
    }

    public function liveSession(Request $request, LiveSession $liveSession): JsonResponse
    {
        $user = Auth::user();
        abort_unless($user, 401);
        abort_if($liveSession->status === 'ended' || $liveSession->ended_at, 422, __('انتهت هذه الجلسة.'));
        abort_unless((int) $liveSession->instructor_id === (int) $user->id, 403);

        return $this->moderate($request, $this->rooms->forLiveSession($liveSession), 'user:'.$user->id);
    }

    public function courseSection(Request $request, CourseSection $section): JsonResponse
    {
        $user = Auth::user();
        abort_unless($user, 401);
        $section->loadMissing('course');
        $course = $section->course;
        abort_unless($course, 404);
        $isInstructor = (int) ($course->instructor_id ?? 0) === (int) $user->id
            || (method_exists($course, 'instructors') && $course->instructors()->where('users.id', $user->id)->exists());
        abort_unless($isInstructor, 403);

        return $this->moderate($request, $this->rooms->forCourseSection($section), 'user:'.$user->id);
    }

    protected function moderate(Request $request, string $roomName, string $hostIdentity): JsonResponse
    {
        $data = $request->validate([
            'action' => 'required|string|in:'.implode(',', self::ACTIONS),
            'identity' => 'required_unless:action,mute_all_audio|nullable|string|max:128',
        ]);
        $action = $data['action'];
        $identity = (string) ($data['identity'] ?? '');

        if ($action !== 'mute_all_audio') {
            if ($identity === $hostIdentity) {
                return response()->json(['ok' => false, 'message' => __('مش ممكن تطبّق الإجراء ده على نفسك.')], 422);
            }
            if ($this->isProtectedIdentity($identity)) {
                return response()->json(['ok' => false, 'message' => __('المشارك غير موجود.')], 404);
            }
        }

        try {
            $client = $this->client();

            if ($action === 'remove') {
                $client->removeParticipant($roomName, $identity);

                return response()->json(['ok' => true, 'action' => $action]);
            }

            if ($action === 'mute_all_audio') {
                $count = 0;
                foreach ($client->listParticipants($roomName)->getParticipants() as $p) {
                    $pid = (string) $p->getIdentity();
                    if ($pid === $hostIdentity || $this->isProtectedIdentity($pid)) {
                        continue;
                    }
                    $count += $this->muteSources($client, $roomName, $p, [TrackSource::MICROPHONE]);
                }

                return response()->json(['ok' => true, 'action' => $action, 'muted' => $count]);
            }

            $sources = match ($action) {
                'mute_audio' => [TrackSource::MICROPHONE],
                'mute_video' => [TrackSource::CAMERA],
                'stop_screen' => [TrackSource::SCREEN_SHARE, TrackSource::SCREEN_SHARE_AUDIO],
            };
            $participant = $client->getParticipant($roomName, $identity);
            $count = $this->muteSources($client, $roomName, $participant, $sources);

            return response()->json(['ok' => true, 'action' => $action, 'muted' => $count]);
        } catch (Throwable $e) {
            Log::warning('LiveKit moderation failed', [
                'room' => $roomName,
                'action' => $action,
                'identity' => $identity,
                'message' => $e->getMessage(),
            ]);

            return response()->json(['ok' => false, 'message' => __('تعذر تنفيذ الإجراء. ممكن المشارك يكون خرج من الغرفة.')], 502);
        }
    }

    /** @param  int[]  $sources */
    protected function muteSources(RoomServiceClient $client, string $roomName, $participant, array $sources): int
    {
        $count = 0;
        foreach ($participant->getTracks() as $track) {
            if (! in_array((int) $track->getSource(), $sources, true) || $track->getMuted()) {
                continue;
            }
            $client->mutePublishedTrack($roomName, (string) $participant->getIdentity(), (string) $track->getSid(), true);
            $count++;
        }

        return $count;
    }

    /** المراقب المخفي ما يظهرش ولا يتأثر بأي إجراء */
    protected function isProtectedIdentity(string $identity): bool
    {
        return str_starts_with($identity, 'obs:') || str_starts_with($identity, 'observer:');
    }

    protected function client(): RoomServiceClient
    {
        $host = (string) (config('livekit.public_url') ?: config('livekit.url'));
        $host = rtrim(str_replace(['wss://', 'ws://'], ['https://', 'http://'], $host), '/');

        return new RoomServiceClient($host, (string) config('livekit.api_key'), (string) config('livekit.api_secret'));
    }
}
