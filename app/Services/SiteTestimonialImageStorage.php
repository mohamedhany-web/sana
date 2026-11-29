<?php

namespace App\Services;

use App\Support\CloudStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * صور آراء الموقع — تُعاد تحجيمها وقصّها حسب المقاس المختار عند الرفع.
 */
class SiteTestimonialImageStorage
{
    public const DIRECTORY = 'site-testimonials';

    /** @var array<string, array{w:int,h:int,label:string}> */
    public const PRESETS = [
        'card' => ['w' => 960, 'h' => 720, 'label' => 'كارت أفقي 960×720'],
        'square' => ['w' => 720, 'h' => 720, 'label' => 'مربع 720×720'],
        'portrait' => ['w' => 720, 'h' => 960, 'label' => 'عمودي 720×960'],
        'avatar' => ['w' => 320, 'h' => 320, 'label' => 'صورة شخصية 320×320'],
    ];

    public static function resolvedDisk(): string
    {
        return CloudStorage::resolveDisk('site_testimonials_disk');
    }

    public static function publicUrl(?string $path): ?string
    {
        return CloudStorage::publicUrlForPath('site_testimonials_disk', $path);
    }

    /**
     * @param  array{w?:int,h?:int,focus_x?:float,focus_y?:float}|null  $options
     */
    public static function store(UploadedFile $file, ?string $oldPath, ?array $options = null): string
    {
        $options = $options ?? [];
        $preset = is_string($options['preset'] ?? null) ? (string) $options['preset'] : 'card';
        if (! isset(self::PRESETS[$preset])) {
            $preset = 'card';
        }

        $targetW = max(64, (int) ($options['w'] ?? self::PRESETS[$preset]['w']));
        $targetH = max(64, (int) ($options['h'] ?? self::PRESETS[$preset]['h']));
        $focusX = self::clamp01((float) ($options['focus_x'] ?? 0.5));
        $focusY = self::clamp01((float) ($options['focus_y'] ?? 0.5));

        $binary = self::resizeCover($file, $targetW, $targetH, $focusX, $focusY);
        $ext = 'jpg';
        $name = Str::uuid()->toString().'.'.$ext;
        $dir = trim(self::DIRECTORY, '/');
        $rel = $dir.'/'.$name;
        $disk = self::resolvedDisk();

        if ($disk === 'public') {
            Storage::disk('public')->makeDirectory($dir);
            Storage::disk('public')->put($rel, $binary, 'public');
        } else {
            Storage::disk($disk)->put($rel, $binary, 'public');
        }

        if (is_string($oldPath) && $oldPath !== '' && $oldPath !== $rel) {
            self::delete($oldPath);
        }

        return $rel;
    }

    public static function delete(?string $path): void
    {
        if (! is_string($path) || $path === '') {
            return;
        }

        $path = str_replace('\\', '/', ltrim($path, '/'));
        foreach (array_unique([self::resolvedDisk(), 'public', 'r2', 's3']) as $d) {
            if (! in_array($d, ['public', 'r2', 's3'], true)) {
                continue;
            }
            try {
                if (Storage::disk($d)->exists($path)) {
                    Storage::disk($d)->delete($path);
                }
            } catch (\Throwable) {
            }
        }
    }

    private static function clamp01(float $v): float
    {
        return max(0.0, min(1.0, $v));
    }

    private static function resizeCover(UploadedFile $file, int $targetW, int $targetH, float $focusX, float $focusY): string
    {
        $srcPath = $file->getRealPath();
        if (! is_string($srcPath) || $srcPath === '' || ! is_file($srcPath)) {
            throw new \RuntimeException('ملف الصورة غير صالح.');
        }

        $info = @getimagesize($srcPath);
        if ($info === false) {
            throw new \RuntimeException('تعذّر قراءة أبعاد الصورة.');
        }

        [$srcW, $srcH] = $info;
        $mime = $info['mime'] ?? $file->getMimeType();

        $src = match ($mime) {
            'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($srcPath),
            'image/png' => @imagecreatefrompng($srcPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($srcPath) : false,
            'image/gif' => @imagecreatefromgif($srcPath),
            default => false,
        };

        if ($src === false) {
            throw new \RuntimeException('صيغة الصورة غير مدعومة للمعالجة.');
        }

        $srcRatio = $srcW / max(1, $srcH);
        $dstRatio = $targetW / max(1, $targetH);

        if ($srcRatio > $dstRatio) {
            $cropH = $srcH;
            $cropW = (int) round($srcH * $dstRatio);
        } else {
            $cropW = $srcW;
            $cropH = (int) round($srcW / $dstRatio);
        }

        $maxX = max(0, $srcW - $cropW);
        $maxY = max(0, $srcH - $cropH);
        $srcX = (int) round($maxX * $focusX);
        $srcY = (int) round($maxY * $focusY);

        $dst = imagecreatetruecolor($targetW, $targetH);
        if ($dst === false) {
            imagedestroy($src);
            throw new \RuntimeException('تعذّر إنشاء صورة جديدة.');
        }

        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);
        imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $targetW, $targetH, $cropW, $cropH);

        ob_start();
        imagejpeg($dst, null, 86);
        $binary = (string) ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        if ($binary === '') {
            throw new \RuntimeException('فشل تصدير الصورة.');
        }

        return $binary;
    }
}
