<?php

namespace App\Http\Controllers;

use App\Models\ClassroomMeeting;
use App\Models\ClassroomMeetingParticipant;
use App\Models\LiveSetting;
use App\Services\LessonMeetingAccess;
use App\Services\SubscriptionLimitService;
use App\Services\TutorAttendanceService;
use App\Support\ShareAnnotationSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ClassroomJoinController extends Controller
{
    /**
     * صفحة الدخول كضيف — لا تتطلب تسجيل دخول.
     * الرابط يُشارك من المعلم: /classroom/join/{code}
     */
    public function show(Request $request, string $code)
    {
        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code));
        if (strlen($code) < 4) {
            abort(404, __('كود الغرفة غير صالح.'));
        }

        $roomName = \App\Support\PlatformBranding::classroomRoomName($code);
        $meeting = ClassroomMeeting::where('code', $code)->first();
        $maxParticipants = (int) ($meeting?->max_participants ?? 25);
        $authUser = $request->user();
        $isLessonMeeting = LessonMeetingAccess::isLessonMeeting($meeting);
        if ($meeting && $isLessonMeeting) {
            $meeting = LessonMeetingAccess::reopenIfStillBooked($meeting);
        }
        $meetingEnded = $meeting
            ? ((bool) $meeting->ended_at || LessonMeetingAccess::isClosedForJoin($meeting))
            : false;
        $lessonJoinDenied = false;
        $lessonJoinMessage = null;
        $lessonBookingReturnUrl = null;

        if ($isLessonMeeting && ! $meetingEnded) {
            if (! $authUser) {
                return redirect()->guest(route('login'))
                    ->with('error', LessonMeetingAccess::denyMessage(null));
            }
            if (! LessonMeetingAccess::canJoin($authUser, $meeting)) {
                $lessonJoinDenied = true;
                $lessonJoinMessage = LessonMeetingAccess::denyMessage($authUser);
            } elseif ((int) $meeting->user_id === (int) $authUser->id
                && ($authUser->isInstructor() || $authUser->isTeacher())) {
                return redirect()->route('instructor.classroom.room', $meeting);
            } else {
                $studentBooking = LessonMeetingAccess::bookingsFor($meeting)
                    ->firstWhere('student_id', $authUser->id);
                if ($studentBooking) {
                    $lessonBookingReturnUrl = route('student.tutor-lessons.bookings.show', $studentBooking);
                }
            }
        }

        if ($authUser && $meeting && ! $meetingEnded && ! $isLessonMeeting) {
            if ((int) $meeting->user_id === (int) $authUser->id
                && ($authUser->isInstructor() || $authUser->isTeacher())) {
                return redirect()->route('instructor.classroom.room', $meeting);
            }
        }

        $jitsiDomain = $lessonJoinDenied ? '' : LiveSetting::getLiveKitHost();
        $livekitTokenUrl = route('classroom.join.livekit-token', $code);
        $joinUrl = url('classroom/join/'.$code);

        return view('classroom.join', compact(
            'code',
            'roomName',
            'meeting',
            'jitsiDomain',
            'livekitTokenUrl',
            'joinUrl',
            'maxParticipants',
            'meetingEnded',
            'authUser',
            'isLessonMeeting',
            'lessonJoinDenied',
            'lessonJoinMessage',
            'lessonBookingReturnUrl'
        ));
    }

    public function enter(Request $request, string $code)
    {
        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code));
        $meeting = ClassroomMeeting::where('code', $code)->firstOrFail();

        $authUser = $request->user();
        if (LessonMeetingAccess::isLessonMeeting($meeting)) {
            $meeting = LessonMeetingAccess::reopenIfStillBooked($meeting);
        }
        if ($meeting->ended_at || LessonMeetingAccess::isClosedForJoin($meeting)) {
            return response()->json([
                'ok' => false,
                'meeting_ended' => true,
                'message' => __('هذا الاجتماع تم إنهاؤه من المعلم.'),
            ], 422);
        }

        if (LessonMeetingAccess::isLessonMeeting($meeting)) {
            if (! LessonMeetingAccess::canJoin($authUser, $meeting)) {
                return response()->json([
                    'ok' => false,
                    'message' => LessonMeetingAccess::denyMessage($authUser),
                ], 403);
            }
            $role = TutorAttendanceService::inferRole($authUser?->id, $meeting);
            if ($role === 'guest' && ! LessonMeetingAccess::isStaff($authUser)) {
                return response()->json([
                    'ok' => false,
                    'message' => LessonMeetingAccess::denyMessage($authUser),
                ], 403);
            }
        }

        $owner = $meeting->user;
        if ($owner && $meeting->started_at && ! LessonMeetingAccess::isLessonMeeting($meeting)) {
            // ميتنج الإدارة له حدوده الخاصة (حد أقصى 480 دقيقة) — نفس حدود AdminClassroomController،
            // مش حدود باقة الأدمن الشخصية (60 دقيقة) وإلا الميتنج بيتقفل على الكل بعد ساعة.
            $isAdminHosted = (bool) data_get($meeting->settings, 'hosted_by_admin', false)
                || in_array((string) ($owner->role ?? ''), ['super_admin', 'admin'], true)
                || (bool) ($owner->is_employee ?? false);
            $limits = $isAdminHosted
                ? ['classroom_max_duration_minutes' => 480]
                : SubscriptionLimitService::limitsForUser($owner);
            $packageMax = (int) $limits['classroom_max_duration_minutes'];
            $effectiveDuration = (int) ($meeting->planned_duration_minutes ?: $packageMax);
            if ($effectiveDuration > $packageMax) {
                $effectiveDuration = $packageMax;
            }
            $expiresAt = $meeting->started_at->copy()->addMinutes($effectiveDuration);
            if ($expiresAt->isPast()) {
                app(TutorAttendanceService::class)->endMeetingAndSync($meeting->fresh());

                return response()->json([
                    'ok' => false,
                    'message' => __('انتهت مدة هذا الاجتماع حسب قيود الباقة.'),
                ], 422);
            }
        }

        $maxParticipants = (int) ($meeting->max_participants ?: 25);
        $activeParticipants = $this->activeParticipantsCount($meeting->id);
        $staffBypassCap = LessonMeetingAccess::isStaff($authUser);
        if (! $staffBypassCap && $activeParticipants >= $maxParticipants) {
            return response()->json([
                'ok' => false,
                'message' => __('تم الوصول للحد الأقصى للطلاب في هذا الاجتماع.'),
            ], 422);
        }

        $displayName = trim((string) ($authUser?->name ?: $request->input('display_name', 'ضيف')));
        if ($displayName === '') {
            $displayName = 'ضيف';
        }
        $displayName = mb_substr($displayName, 0, 120);

        $token = Str::random(48);
        $participantRole = TutorAttendanceService::inferRole($authUser?->id, $meeting);
        if ($authUser && $participantRole === 'guest' && (int) $meeting->user_id === (int) $authUser->id) {
            $participantRole = 'instructor';
        }

        $participant = ClassroomMeetingParticipant::create([
            'classroom_meeting_id' => $meeting->id,
            'user_id' => $authUser?->id,
            'participant_role' => $participantRole !== 'guest' ? $participantRole : null,
            'token' => $token,
            'display_name' => $authUser?->name ?: $displayName,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'joined_at' => now(),
            'last_seen_at' => now(),
        ]);

        app(TutorAttendanceService::class)->handleParticipantJoined($meeting, $participant);

        $newCount = $this->activeParticipantsCount($meeting->id);
        if ($newCount > (int) ($meeting->participants_peak ?? 0)) {
            $meeting->update(['participants_peak' => $newCount]);
        }

        $attendance = app(TutorAttendanceService::class);
        $snapshot = $attendance->presenceSnapshot($meeting->fresh(), $authUser?->id);

        return response()->json([
            'ok' => true,
            'token' => $token,
            'active_participants' => $snapshot['active_participants'],
            'max_participants' => $maxParticipants,
            'allow_participant_whiteboard' => $meeting->allowsParticipantWhiteboard(),
        ] + $snapshot);
    }

    public function heartbeat(Request $request, string $code)
    {
        $token = (string) $request->input('token');
        if ($token === '') {
            return response()->json(['ok' => false], 422);
        }

        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code));
        $meeting = ClassroomMeeting::where('code', $code)->firstOrFail();
        $participant = ClassroomMeetingParticipant::where('classroom_meeting_id', $meeting->id)
            ->where('token', $token)
            ->first();

        if (! $participant) {
            return response()->json(['ok' => false], 404);
        }

        $attendance = app(TutorAttendanceService::class);

        // لو المشارك اتعلّم "خرج" بسبب تأخر النبضة (شبكة/تبويب خلفي) نرجّعه بدل ما نطرده.
        // الخروج بسبب التأخر بيسجّل left_at = آخر ظهور (أقدم من مهلة الحضور دايماً)،
        // أما الخروج المقصود (/leave) فبيسجّل وقت الخروج الحالي — ده ما بنرجّعوش (404).
        if ($participant->left_at) {
            $meeting->refresh();
            if ($meeting->ended_at || LessonMeetingAccess::isClosedForJoin($meeting)) {
                return response()->json([
                    'ok' => false,
                    'meeting_ended' => true,
                    'message' => __('قام المعلم بإنهاء الاجتماع.'),
                ], 409);
            }
            if (! TutorAttendanceService::wasExpiredAsStale($participant)) {
                return response()->json(['ok' => false], 404);
            }
            $participant->update(['left_at' => null, 'last_seen_at' => now()]);
            $attendance->handleParticipantJoined($meeting, $participant->fresh());
        }

        $participant->update(['last_seen_at' => now()]);
        $attendance->expireStaleParticipants($meeting);
        $meeting->refresh();
        $meetingEnded = (bool) $meeting->ended_at || LessonMeetingAccess::isClosedForJoin($meeting);
        if ($meetingEnded) {
            $participant->update(['left_at' => now(), 'last_seen_at' => now()]);

            return response()->json([
                'ok' => false,
                'meeting_ended' => true,
                'message' => __('قام المعلم بإنهاء الاجتماع.'),
            ], 409);
        }

        foreach ($attendance->bookingsForMeeting($meeting) as $booking) {
            $attendance->evaluateCoPresence($booking->fresh(), $meeting);
        }
        $snapshot = $attendance->presenceSnapshot($meeting->fresh(), $participant->user_id);

        return response()->json([
            'ok' => true,
            'meeting_ended' => false,
            'max_participants' => (int) ($meeting->max_participants ?: 25),
            'allow_participant_whiteboard' => $meeting->allowsParticipantWhiteboard(),
        ] + $snapshot);
    }

    public function leave(Request $request, string $code)
    {
        $token = (string) $request->input('token');
        if ($token === '') {
            return response()->json(['ok' => false], 422);
        }

        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code));
        $meeting = ClassroomMeeting::where('code', $code)->firstOrFail();
        $participant = ClassroomMeetingParticipant::where('classroom_meeting_id', $meeting->id)
            ->where('token', $token)
            ->whereNull('left_at')
            ->first();

        if ($participant) {
            $participant->update(['left_at' => now(), 'last_seen_at' => now()]);
            app(TutorAttendanceService::class)->handleParticipantLeft($meeting, $participant);
        }

        return response()->json(['ok' => true]);
    }

    public function pushShareAnnotation(Request $request, string $code)
    {
        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code));
        $meeting = ClassroomMeeting::where('code', $code)->firstOrFail();

        if (! $meeting->allowsParticipantWhiteboard() || ! $meeting->started_at || $meeting->ended_at) {
            return response()->json(['message' => __('غير مسموح')], 422);
        }

        $token = (string) $request->input('token');
        if ($token === '') {
            return response()->json(['message' => __('رمز غير صالح')], 422);
        }

        $participant = ClassroomMeetingParticipant::where('classroom_meeting_id', $meeting->id)
            ->where('token', $token)
            ->whereNull('left_at')
            ->first();

        if (! $participant) {
            return response()->json(['message' => __('غير مصرح')], 403);
        }

        $clean = ShareAnnotationSanitizer::polylines($request->input('polylines'));
        $key = 'mx_share_ann_classroom_'.$meeting->id;
        $all = Cache::get($key, []);
        $layerKey = 'g_'.substr(hash('sha256', $token), 0, 24);
        $all[$layerKey] = [
            'name' => $participant->display_name,
            'polylines' => $clean,
            'ts' => now()->timestamp,
        ];
        Cache::put($key, $all, now()->addHours(6));

        return response()->json(['ok' => true]);
    }

    private function activeParticipantsCount(int $meetingId): int
    {
        return ClassroomMeetingParticipant::query()
            ->where('classroom_meeting_id', $meetingId)
            ->whereNull('left_at')
            ->where('last_seen_at', '>=', now()->subMinutes(2))
            ->count();
    }
}
