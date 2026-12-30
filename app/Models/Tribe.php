<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tribe extends Model
{
    protected $fillable = ['name', 'name_js'];

    protected function casts(): array
    {
        return [
            'name_js' => 'array',
        ];
    }

    public function families(): HasMany
    {
        return $this->hasMany(Family::class);
    }
}
