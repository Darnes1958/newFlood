<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FamilyShow extends Model
{
    protected $fillable = [
        'name',
        'name_js',
        'big_family_id',
        'country_id',
        'nation',
        'who',
    ];

    protected function casts(): array
    {
        return [
            'name_js' => 'array',
        ];
    }

    public function bigFamily(): BelongsTo
    {
        return $this->belongsTo(BigFamily::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function families(): HasMany
    {
        return $this->hasMany(Family::class);
    }

    public function victims(): HasMany
    {
        return $this->hasMany(Victim::class);
    }
}
