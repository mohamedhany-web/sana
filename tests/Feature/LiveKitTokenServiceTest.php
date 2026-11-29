<?php

namespace Tests\Feature;

use App\Services\LiveKit\LiveKitRole;
use App\Services\LiveKit\LiveKitTokenService;
use Tests\TestCase;

/**
 * توكن LiveKit: الصلاحيات + إعداد TURN (ما نلغيش TURN المدمج في LiveKit من غير قصد).
 */
class LiveKitTokenServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'livekit.api_key' => 'test-key',
            'livekit.api_secret' => 'test-secret-test-secret-test-secret',
            'livekit.url' => 'wss://livekit.invalid',
            'livekit.token_ttl' => 14400,
            'livekit.turn.secret' => 'turn-secret',
            'livekit.turn.url' => 'turn:livekit.invalid:3478',
            'livekit.turn.url_tls' => 'turns:livekit.invalid:5349',
        ]);
    }

    private function claims(string $jwt): array
    {
        $parts = explode('.', $jwt);

        return json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);
    }

    public function test_custom_turn_is_off_by_default_so_livekit_builtin_turn_is_used(): void
    {
        config(['livekit.turn.enabled' => false]);

        $payload = app(LiveKitTokenService::class)->issue('room-1', 'user:5', 'Ali');

        $this->assertSame([], $payload['ice_servers']);
    }

    public function test_custom_turn_includes_tls_url_when_enabled(): void
    {
        config(['livekit.turn.enabled' => true]);

        $payload = app(LiveKitTokenService::class)->issue('room-1', 'user:5', 'Ali');

        $this->assertCount(1, $payload['ice_servers']);
        $server = $payload['ice_servers'][0];
        $this->assertContains('turn:livekit.invalid:3478?transport=udp', $server['urls']);
        $this->assertContains('turns:livekit.invalid:5349?transport=tcp', $server['urls']);
        $this->assertStringEndsWith(':user:5', $server['username']);
        $this->assertSame(
            base64_encode(hash_hmac('sha1', $server['username'], 'turn-secret', true)),
            $server['credential']
        );
    }

    public function test_custom_turn_without_secret_sends_nothing(): void
    {
        config(['livekit.turn.enabled' => true, 'livekit.turn.secret' => '']);

        $payload = app(LiveKitTokenService::class)->issue('room-1', 'user:5', 'Ali');

        $this->assertSame([], $payload['ice_servers']);
    }

    public function test_hidden_observer_token_cannot_publish_and_is_hidden(): void
    {
        $payload = app(LiveKitTokenService::class)->issue('room 1!', 'obs:9', 'Observer', LiveKitRole::HIDDEN_OBSERVER);
        $claims = $this->claims($payload['token']);

        // sanitize: المسافات → - ثم إزالة الرموز غير المسموحة → room-1
        $this->assertSame('room-1', $payload['room']);
        $this->assertSame('obs:9', $claims['sub']);
        $this->assertTrue($claims['video']['roomJoin']);
        $this->assertSame('room-1', $claims['video']['room']);
        $this->assertFalse($claims['video']['canPublish']);
        $this->assertTrue($claims['video']['hidden']);
        $this->assertEqualsWithDelta(time() + 14400, $claims['exp'], 5);
    }
}
