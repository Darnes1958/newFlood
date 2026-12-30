<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Country extends Model
{
    protected $fillable = ['name', 'name_js', 'short', 'image'];

    protected function casts(): array
    {
        return [
            'name_js' => 'array',
        ];
    }

    public function familyShows(): HasMany
    {
        return $this->hasMany(FamilyShow::class);
    }

    public function families(): HasMany
    {
        return $this->hasMany(Family::class);
    }

    public function victims(): HasManyThrough
    {
        return $this->hasManyThrough(Victim::class, FamilyShow::class);
    }
}

