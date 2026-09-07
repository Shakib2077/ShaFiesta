<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Avatar
{
    protected const PALETTE = [
        ['#4f6ef7', '#9333ea'], ['#0ea5e9', '#2563eb'], ['#10b981', '#0d9488'],
        ['#f59e0b', '#ea580c'], ['#ec4899', '#be185d'], ['#8b5cf6', '#6d28d9'],
        ['#14b8a6', '#0891b2'], ['#f43f5e', '#e11d48'],
    ];

    /**
     * Build an avatar PNG for a person's name, return public-disk relative path.
     */
    public static function make(string $name, int $seed = 0, int $size = 256): string
    {
        $hash = md5(Str::lower($name).$seed);
        $path = 'avatars/'.$hash.'.png';
        if (Storage::disk('public')->exists($path)) {
            return $path;
        }

        [$c1, $c2] = self::PALETTE[$seed % count(self::PALETTE)];

        $img = imagecreatetruecolor($size, $size);
        $gradient = imagecreatetruecolor(1, $size);
        [$r1, $g1, $b1] = self::hex($c1);
        [$r2, $g2, $b2] = self::hex($c2);
        for ($y = 0; $y < $size; $y++) {
            $t = $y / $size;
            $col = imagecolorallocate($gradient,
                (int) round($r1 + ($r2 - $r1) * $t),
                (int) round($g1 + ($g2 - $g1) * $t),
                (int) round($b1 + ($b2 - $b1) * $t));
            imagesetpixel($gradient, 0, $y, $col);
        }
        imagecopyresized($img, $gradient, 0, 0, 0, 0, $size, $size, 1, $size);

        // Draw subtle deco circles
        $deco = imagecolorallocatealpha($img, 255, 255, 255, 70);
        imagefilledellipse($img, (int) ($size * 0.85), (int) ($size * 0.15), (int) ($size * 0.55), (int) ($size * 0.55), $deco);
        $deco2 = imagecolorallocatealpha($img, 255, 255, 255, 45);
        imagefilledellipse($img, (int) ($size * 0.1), (int) ($size * 0.9), (int) ($size * 0.45), (int) ($size * 0.45), $deco2);

        $initials = self::initials($name);
        $white = imagecolorallocate($img, 255, 255, 255);
        $font = self::font();
        $fontSize = (int) ($size * 0.28);
        if ($font) {
            $box = imagettfbbox($fontSize, 0, $font, $initials);
            $w = abs($box[2] - $box[0]);
            $h = abs($box[7] - $box[1]);
            $x = (int) (($size - $w) / 2);
            $y = (int) (($size + $h) / 2);
            imagettftext($img, $fontSize, 0, $x, $y, $white, $font, $initials);
        } else {
            imagestring($img, 5, (int) ($size / 2 - 10), (int) ($size / 2 - 8), $initials, $white);
        }

        ob_start();
        imagepng($img);
        $png = ob_get_clean();
        imagedestroy($img);
        imagedestroy($gradient);

        Storage::disk('public')->put($path, $png);

        return $path;
    }

    public static function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : '?';
    }

    protected static function hex(string $hex): array
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }

        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    protected static function font(): ?string
    {
        $candidates = [
            'C:/Windows/Fonts/arialbd.ttf',
            'C:/Windows/Fonts/segoeuib.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
        ];
        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }
}
