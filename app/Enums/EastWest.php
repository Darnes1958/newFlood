<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum EastWest: int implements HasLabel
{
    /** شرق وادي درنة داخل المدينة */
    case EastOfValley = 1;

    /** غرب وادي درنة داخل المدينة */
    case WestOfValley = 2;

    /** وادي الناقة عند مدخل المدينة */
    case WadiAlNaqa = 3;

    /** سكان الوادي نفسه أعلى جنوب المدينة وعلى ضفتيه */
    case WadiDerna = 4;

    case Unspecified = 5;

    public function getLabel(): ?string
    {
        return $this->label();
    }

    public function label(): string
    {
        return match ($this) {
            self::EastOfValley => 'شرق الوادي',
            self::WestOfValley => 'غرب الوادي',
            self::WadiAlNaqa => 'وادي الناقة',
            self::WadiDerna => 'وادي درنة',
            self::Unspecified => 'غير محدد',
        };
    }
}
