<?php

namespace App\Support;

use Illuminate\Support\Str;

class MediaPublik
{
    public static function url(?string $path): ?string
    {
        if (! is_string($path)) {
            return null;
        }

        $bersih = trim($path);
        if ($bersih === '') {
            return null;
        }

        if (Str::startsWith($bersih, 'blob:')) {
            return $bersih;
        }

        if (Str::startsWith($bersih, ['http://', 'https://'])) {
            return $bersih;
        }

        $relatif = ltrim($bersih, '/');
        if (Str::startsWith($relatif, ['aset-demo/', 'aset-tema/', 'musik/', 'logo/', 'storage/'])) {
            return asset($relatif);
        }

        return asset('storage/'.$relatif);
    }
}
