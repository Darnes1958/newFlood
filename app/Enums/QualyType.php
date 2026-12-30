<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum QualyType: int implements HasLabel
{
    case Primary = 1;
    case Preparatory = 2;
    case Secondary = 3;
    case Bachelor = 4;
    case Licence = 5;
    case Master = 6;
    case Doctorate = 7;
    case HigherInstitute = 8;
    case IntermediateInstitute = 9;

    public function getLabel(): ?string
    {
        return $this->label();
    }

    public function label(): string
    {
        return match ($this) {
            self::Primary => 'ابتدائي',
            self::Preparatory => 'إعدادي',
            self::Secondary => 'ثانوي',
            self::Bachelor => 'بكالوريوس',
            self::Licence => 'ليسانس',
            self::Master => 'ماجستير',
            self::Doctorate => 'دكتوراه',
            self::HigherInstitute => 'معهد عالي',
            self::IntermediateInstitute => 'معهد متوسط',
        };
    }
}
