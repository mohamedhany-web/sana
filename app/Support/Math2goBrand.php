<?php

namespace App\Support;

class Math2goBrand
{
    public static function assetUrl(string $key): ?string
    {
        $rel = config('brand.assets.'.$key);
        if (! is_string($rel) || $rel === '') {
            return null;
        }

        return asset($rel);
    }

    /**
     * @return array{webp:?string,png:?string}
     */
    public static function picture(string $webpKey, string $pngKey): array
    {
        return [
            'webp' => self::assetUrl($webpKey),
            'png' => self::assetUrl($pngKey),
        ];
    }

    /**
     * Public live catalog URL — always bookable tutors, optionally scoped by session type.
     *
     * @param  'one_to_one'|'small_group'|null  $sessionType
     */
    public static function liveInstructorsUrl(?string $sessionType = 'one_to_one'): string
    {
        $query = ['availability' => 'bookable'];
        if (in_array($sessionType, ['one_to_one', 'small_group'], true)) {
            $query['session_type'] = $sessionType;
        }

        return route('public.instructors.index', $query);
    }
}
