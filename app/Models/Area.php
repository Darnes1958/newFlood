<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Area extends Model
{
    protected $fillable = ['name', 'name_js'];

    protected function casts(): array
    {
        return [
            'name_js' => 'array',
        ];
    }

    public function streets(): HasMany
    {
        return $this->hasMany(Street::class);
    }

    public function victims(): HasManyThrough
    {
        return $this->hasManyThrough(Victim::class, Street::class);
    }
}
