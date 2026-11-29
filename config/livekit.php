<?php

return [

    /*
    |--------------------------------------------------------------------------
    | LiveKit (math2go realtime classrooms)
    |--------------------------------------------------------------------------
    | Self-hosted SFU at live.math2goedu.com — used for ClassroomMeeting,
    | LiveSession, and curriculum unit rooms.
    */

    'url' => env('LIVEKIT_URL', 'wss://live.math2goedu.com'),

    'public_url' => env('LIVEKIT_PUBLIC_URL', 'https://live.math2goedu.com'),

    'api_key' => env('LIVEKIT_API_KEY'),

    'api_secret' => env('LIVEKIT_API_SECRET'),

    /**
     * مدة توكن الدخول بالثواني (الافتراضي 10 دقايق، توصية LiveKit).
     * التوكن بيتحقق منه وقت أول اتصال بس، والسيرفر بيجدده طول ما الاتصال قايم،
     * وكل إعادة اتصال كاملة عندنا بتطلب توكن جديد — فالمدة القصيرة آمنة ومش بتقطع الحصص.
     */
    'token_ttl' => (int) env('LIVEKIT_TOKEN_TTL', 600),

    /*
    | TURN مخصص (coturn منفصل بـ REST secret).
    | مهم: لو اتبعت للمتصفح، مكتبة livekit-client بتتجاهل TURN المدمج في LiveKit بالكامل.
    | فخليه false (الافتراضي) طالما TURN المدمج في livekit.yaml شغال، وفعّله بس لو عندك coturn
    | شغال فعلاً بنفس LIVEKIT_TURN_SECRET (static-auth-secret).
    */
    'turn' => [
        'enabled' => filter_var(env('LIVEKIT_CUSTOM_TURN', false), FILTER_VALIDATE_BOOL),
        'url' => env('LIVEKIT_TURN_URL', 'turn:turn.math2goedu.com:3478'),
        'url_tls' => env('LIVEKIT_TURN_URL_TLS', 'turns:turn.math2goedu.com:443'),
        'secret' => env('LIVEKIT_TURN_SECRET'),
    ],

];
