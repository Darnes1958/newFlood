<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BigFamily extends Model
{
    protected $fillable = ['name', 'tarkeba_id'];

    public function tarkeba(): BelongsTo
    {
        return $this->belongsTo(Tarkeba::class);
    }

    public function familyShows(): HasMany
    {
        return $this->hasMany(FamilyShow::class);
    }

    public function families(): HasMany
    {
        return $this->hasMany(Family::class);
    }
}
