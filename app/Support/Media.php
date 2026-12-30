<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Throwable;

class Media
{
    /**
     * رابط موقَّع لصورة من القرص الخاص (storage/app/private).
     */
    public static function url(?string $path): ?string
    {
        if (! filled($path)) {
            return null;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        try {
            if (! Storage::disk('local')->exists($path)) {
                return null;
            }

            // القرص الخاص يتطلب توقيعًا مؤقتًا وإلا يظهر 403
            return Storage::disk('local')->temporaryUrl(
                $path,
                now()->addHours(12)
            );
        } catch (Throwable) {
            return null;
        }
    }
}
