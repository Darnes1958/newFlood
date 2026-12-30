<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Family extends Model
{
    protected $fillable = [
        'name',
        'family_show_id',
        'big_family_id',
        'tribe_id',
        'country_id',
        'nation',
        'who',
        'ok',
    ];

    protected function casts(): array
    {
        return [
            'ok' => 'boolean',
        ];
    }

    public function familyShow(): BelongsTo
    {
        return $this->belongsTo(FamilyShow::class);
    }

    public function bigFamily(): BelongsTo
    {
        return $this->belongsTo(BigFamily::class);
    }

    public function tribe(): BelongsTo
    {
        return $this->belongsTo(Tribe::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function victims(): HasMany
    {
        return $this->hasMany(Victim::class);
    }
}
