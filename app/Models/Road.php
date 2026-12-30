<?php

namespace App\Models;

use App\Enums\EastWest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Road extends Model
{
    protected $fillable = ['name', 'name_js', 'east_west', 'image'];

    protected function casts(): array
    {
        return [
            'name_js' => 'array',
            'east_west' => EastWest::class,
            'image' => 'array',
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
