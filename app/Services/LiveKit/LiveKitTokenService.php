<?php

namespace App\Services\LiveKit;

use Agence104\LiveKit\AccessToken;
use Agence104\LiveKit\AccessTokenOptions;
use Agence104\LiveKit\VideoGrant;
use RuntimeException;

class LiveKitTokenService
{
    public function __construct(
        protected LiveKitRoomService $rooms,
    ) {}

    /**
     * Mint a LiveKit access token for a single room + role.
     *
     * @param  array{mute_on_join?: bool, video_off_on_join?: bool}  $options
     * @return array{token: string, url: string, room: string, identity: string, role: string, ttl: int}
     */
    public function issue(
        string $roomName,
        string $identity,
        string $displayName,
        string $role = LiveKitRole::PARTICIPANT,
        array $options = [],
    ): array {
        $apiKey = (string) config('livekit.api_key');
        $apiSecret = (string) config('livekit.api_secret');
        $url = (string) config('livekit.url');
        $ttl = max(300, (int) config('livekit.token_ttl', 14400));

        if ($apiKey === '' || $apiSecret === '') {
            throw new RuntimeException('مفاتيح LiveKit غير مضبوطة على السيرفر. أضف LIVEKIT_API_KEY و LIVEKIT_API_SECRET في ملف .env ثم نفّذ php artisan config:clear.');
        }

        $room = $this->rooms->sanitize($roomName);
        $identity = $this->sanitizeIdentity($identity);
        $displayName = mb_substr(trim($displayName) !== '' ? trim($displayName) : $identity, 0, 120);
        $grants = LiveKitRole::grants($role);

        $tokenOptions = (new AccessTokenOptions)
            ->setIdentity($identity)
            ->setName($displayName)
            ->setTtl($ttl);

        $videoGrant = (new VideoGrant)
            ->setRoomJoin(true)
            ->setRoomName($room)
            ->setCanPublish($grants['can_publish'])
            ->setCanSubscribe($grants['can_subscribe'])
            ->setCanPublishData($grants['can_publish_data']);

        if (! empty($grants['hidden'])) {
            if (method_exists($videoGrant, 'setHidden')) {
                $videoGrant->setHidden(true);
            } elseif (property_exists($videoGrant, 'hidden')) {
                $videoGrant->hidden = true;
            }
        }

        $token = (new AccessToken($apiKey, $apiSecret))
            ->init($tokenOptions)
            ->setGrant($videoGrant)
            ->toJwt();

        return [
            'token' => $token,
            'url' => $url,
            'room' => $room,
            'identity' => $identity,
            'role' => $role,
            'ttl' => $ttl,
            'mute_on_join' => (bool) ($options['mute_on_join'] ?? false),
            'video_off_on_join' => (bool) ($options['video_off_on_join'] ?? false),
            'ice_servers' => $this->turnIceServers($identity, $ttl),
        ];
    }

    /**
     * بيانات TURN مؤقتة (REST auth لـ coturn) — بتتبعت بس لو LIVEKIT_CUSTOM_TURN=true.
     *
     * تحذير: أي ice_servers بتتبعت للمتصفح بتلغي TURN المدمج في LiveKit (اللي السيرفر بيبعته
     * في join response). لو coturn مش شغال أو السر مختلف، المستخدمين على شبكات بتقفل UDP
     * مش هيعرفوا يتصلوا خالص. عشان كده الافتراضي: ما نبعتش حاجة ونسيب LiveKit يدير TURN.
     *
     * @return array<int, array{urls: array<int, string>, username: string, credential: string}>
     */
    protected function turnIceServers(string $identity, int $ttl): array
    {
        if (! config('livekit.turn.enabled', false)) {
            return [];
        }

        $secret = (string) config('livekit.turn.secret');
        $base = trim((string) config('livekit.turn.url'));
        $tls = trim((string) config('livekit.turn.url_tls'));
        if ($secret === '' || ($base === '' && $tls === '')) {
            return [];
        }

        $urls = [];
        if ($base !== '') {
            $urls[] = $base.'?transport=udp';
            $urls[] = $base.'?transport=tcp';
        }
        // TURN على TLS: الحل الوحيد للشبكات اللي مش بتسمح غير ببورتات الويب
        if ($tls !== '') {
            $urls[] = $tls.'?transport=tcp';
        }

        $username = (time() + $ttl).':'.$identity;
        $credential = base64_encode(hash_hmac('sha1', $username, $secret, true));

        return [[
            'urls' => $urls,
            'username' => $username,
            'credential' => $credential,
        ]];
    }

    public function identityForUser(int $userId): string
    {
        return 'user:'.$userId;
    }

    public function identityForObserver(int $userId): string
    {
        return 'obs:'.$userId;
    }

    public function identityForGuest(string $participantToken): string
    {
        return 'guest:'.substr(hash('sha256', $participantToken), 0, 32);
    }

    protected function sanitizeIdentity(string $identity): string
    {
        $identity = trim($identity);
        $identity = preg_replace('/\s+/', '-', $identity) ?? $identity;
        $identity = preg_replace('/[^A-Za-z0-9_\-\:\.]/', '', $identity) ?? $identity;

        if ($identity === '') {
            throw new RuntimeException('LiveKit identity cannot be empty.');
        }

        return mb_substr($identity, 0, 128);
    }
}
