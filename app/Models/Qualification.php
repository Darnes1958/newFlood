<?php

namespace App\Models;

use App\Enums\QualyType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Qualification extends Model
{
    protected $fillable = ['name', 'qualy_type'];

    protected function casts(): array
    {
        return [
            'qualy_type' => QualyType::class,
        ];
    }

    public function victims(): HasMany
    {
        return $this->hasMany(Victim::class);
    }
}
