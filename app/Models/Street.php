<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Street extends Model
{
    protected $fillable = [
        'name',
        'name_js',
        'area_id',
        'road_id',
        'building',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'name_js' => 'array',
            'building' => 'boolean',
            'image' => 'array',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function road(): BelongsTo
    {
        return $this->belongsTo(Road::class);
    }

    public function victims(): HasMany
    {
        return $this->hasMany(Victim::class);
    }
}
