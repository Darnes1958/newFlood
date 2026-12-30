<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum JobType: int implements HasLabel, HasColor
{
    case Education = 1;
    case Health = 2;
    case HigherEducation = 3;
    case Judiciary = 4;
    case ArmedForces = 5;
    case Interior = 6;
    case Engineering = 7;
    case Professional = 8;
    case Freelance = 9;

    public function getLabel(): ?string
    {
        return $this->label();
    }

    public function getColor(): string|array|null
    {
        return $this->color();
    }

    public function label(): string
    {
        return match ($this) {
            self::Education => 'التعليم',
            self::Health => 'الصحة',
            self::HigherEducation => 'التعليم العالي',
            self::Judiciary => 'النيابة',
            self::ArmedForces => 'القوات المسلحة',
            self::Interior => 'الداخلية',
            self::Engineering => 'هندسة',
            self::Professional => 'مهنية',
            self::Freelance => 'أعمال حرة',
        };
    }

    public function labelEn(): string
    {
        return match ($this) {
            self::Education => 'Education',
            self::Health => 'Health',
            self::HigherEducation => 'Higher education',
            self::Judiciary => 'Judiciary',
            self::ArmedForces => 'Armed Forces',
            self::Interior => 'Interior',
            self::Engineering => 'Engineering',
            self::Professional => 'Professional',
            self::Freelance => 'Freelance work',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Education => 'info',
            self::Health => 'success',
            self::HigherEducation => 'primary',
            self::Judiciary => 'warning',
            self::ArmedForces => 'danger',
            self::Interior => 'gray',
            self::Engineering => 'cyan',
            self::Professional => 'fuchsia',
            self::Freelance => 'orange',
        };
    }
}
