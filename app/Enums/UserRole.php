<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasLabel
{
    case Viewer = 'viewer';
    case Editor = 'editor';

    public function getLabel(): ?string
    {
        return $this->label();
    }

    public function label(): string
    {
        return match ($this) {
            self::Viewer => 'اطلاع فقط',
            self::Editor => 'إدخال وتعديل',
        };
    }

    public function canManage(): bool
    {
        return $this === self::Editor;
    }
}
