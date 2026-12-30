<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Gender: string implements HasLabel
{
    case Male = 'ذكر';
    case Female = 'أنثى';

    public function getLabel(): ?string
    {
        return $this->label();
    }

    public function label(): string
    {
        return $this->value;
    }
}
