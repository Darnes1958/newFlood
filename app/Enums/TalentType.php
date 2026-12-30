<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TalentType: int implements HasLabel, HasColor
{
    case Talents = 1;
    case Darnes = 2;
    case Alafriqi = 3;
    case RedCrescent = 4;
    case Scouts = 5;
    case MemorizersImams = 6;

    public function getLabel(): ?string
    {
        return $this->label();
    }

    public function getColor(): string | array | null
    {
        return $this->color();
    }

    public function label(): string
    {
        return match ($this) {
            self::Talents => 'مواهب',
            self::Darnes => 'دارنس',
            self::Alafriqi => 'الأفريقي',
            self::RedCrescent => 'الهلال الأحمر',
            self::Scouts => 'الكشافة والمرشدات',
            self::MemorizersImams => 'حفظة وأئمة ومؤذنين مساجد',
        };
    }

    public function labelEn(): string
    {
        return match ($this) {
            self::Talents => 'Talents',
            self::Darnes => 'Darnes Club',
            self::Alafriqi => 'Alafriqi Club',
            self::RedCrescent => 'Red Crescent',
            self::Scouts => 'Scouts and Guides',
            self::MemorizersImams => 'Memorizers, imams and mosque administrators',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Talents => 'rose',
            self::Darnes => 'primary',
            self::Alafriqi => 'success',
            self::RedCrescent => 'danger',
            self::Scouts => 'fuchsia',
            self::MemorizersImams => 'blue',
        };
    }
}
