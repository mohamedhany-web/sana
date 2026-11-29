<?php

namespace Tests\Feature;

use App\Models\ClassroomMeeting;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * تحكم المعلم من السيرفر + حدود الطلبات على مسارات دخول الحصص العامة.
 */
class LiveKitModerationAndThrottleTest extends TestCase
{
    private User $host;

    private User $student;

    private ClassroomMeeting $meeting;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'session.driver' => 'array',
            'cache.default' => 'array',
            'queue.default' => 'sync',
            'livekit.api_key' => 'test-key',
            'livekit.api_secret' => 'test-secret-test-secret-test-secret',
            'livekit.url' => 'wss://livekit.invalid',
            'livekit.public_url' => 'https://livekit.invalid',
        ]);
        DB::purge('sqlite');
        DB::reconnect('sqlite');
        DB::setDefaultConnection('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('password')->nullable();
            $table->string('role')->default('student');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_employee')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });
        // حساب المعلم بيقرا بروفايله في الـ middleware
        Schema::create('instructor_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('status')->nullable();
            $table->timestamps();
        });
        Schema::create('classroom_meetings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('code')->unique();
            $table->string('title')->nullable();
            $table->string('room_name')->nullable();
            $table->json('settings')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
        });

        $this->host = User::create(['name' => 'معلم', 'email' => 'host@test.local', 'password' => Hash::make('x'), 'role' => 'instructor']);
        $this->student = User::create(['name' => 'طالب', 'email' => 'student@test.local', 'password' => Hash::make('x'), 'role' => 'student']);
        $this->meeting = ClassroomMeeting::forceCreate([
            'user_id' => $this->host->id,
            'code' => 'ABCD1234',
            'room_name' => 'm2g-test-room',
            'started_at' => now(),
        ]);

        $this->withoutMiddleware([
            \App\Http\Middleware\PreventConcurrentSessions::class,
            \App\Http\Middleware\SecurityHeadersMiddleware::class,
            \App\Http\Middleware\LogActivityMiddleware::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        ]);
    }

    public function test_guest_cannot_moderate(): void
    {
        $this->postJson(route('livekit.classroom.moderate', $this->meeting), ['action' => 'mute_all_audio'])
            ->assertStatus(401);
    }

    public function test_student_cannot_moderate_someone_elses_room(): void
    {
        $this->actingAs($this->student)
            ->postJson(route('livekit.classroom.moderate', $this->meeting), [
                'action' => 'remove',
                'identity' => 'user:'.$this->host->id,
            ])
            ->assertStatus(403);
    }

    public function test_host_request_is_validated(): void
    {
        $this->actingAs($this->host)
            ->postJson(route('livekit.classroom.moderate', $this->meeting), ['action' => 'delete_room'])
            ->assertStatus(422);

        $this->actingAs($this->host)
            ->postJson(route('livekit.classroom.moderate', $this->meeting), ['action' => 'remove'])
            ->assertStatus(422);

        // unmute_all_audio لا يحتاج identity
        $this->actingAs($this->host)
            ->postJson(route('livekit.classroom.moderate', $this->meeting), ['action' => 'unmute_all_audio'])
            ->assertStatus(502); // السيرفر التجريبي لـ LiveKit مش متصل — بس الـ validation عدّى

        // unmute_audio يحتاج identity
        $this->actingAs($this->host)
            ->postJson(route('livekit.classroom.moderate', $this->meeting), ['action' => 'unmute_audio'])
            ->assertStatus(422);
    }

    public function test_host_cannot_target_self_or_hidden_observer(): void
    {
        $this->actingAs($this->host)
            ->postJson(route('livekit.classroom.moderate', $this->meeting), [
                'action' => 'remove',
                'identity' => 'user:'.$this->host->id,
            ])
            ->assertStatus(422);

        $this->actingAs($this->host)
            ->postJson(route('livekit.classroom.moderate', $this->meeting), [
                'action' => 'mute_audio',
                'identity' => 'obs:99',
            ])
            ->assertStatus(404);
    }

    public function test_moderation_blocked_after_meeting_ended(): void
    {
        $this->meeting->forceFill(['ended_at' => now()])->save();

        $this->actingAs($this->host)
            ->postJson(route('livekit.classroom.moderate', $this->meeting), ['action' => 'mute_all_audio'])
            ->assertStatus(422);
    }

    public function test_public_enter_is_rate_limited_per_ip_and_room(): void
    {
        $url = route('classroom.join.enter', 'NOPE0000');
        for ($i = 0; $i < 40; $i++) {
            $this->postJson($url, ['display_name' => 'x'])->assertStatus(404);
        }
        $this->postJson($url, ['display_name' => 'x'])->assertStatus(429);

        // كود غرفة تاني من نفس الـ IP لسه مسموح
        $this->postJson(route('classroom.join.enter', 'OTHER000'), ['display_name' => 'x'])->assertStatus(404);
    }

    public function test_heartbeat_is_rate_limited_per_participant_token(): void
    {
        $url = route('classroom.join.heartbeat', 'NOPE0000');
        for ($i = 0; $i < 40; $i++) {
            $this->postJson($url, ['token' => 'tok-a'])->assertStatus(404);
        }
        $this->postJson($url, ['token' => 'tok-a'])->assertStatus(429);

        // مشارك تاني ورا نفس الراوتر مش بيتأثر
        $this->postJson($url, ['token' => 'tok-b'])->assertStatus(404);
    }
}
