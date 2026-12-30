<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarkeba extends Model
{
    protected $fillable = ['name'];

    public function bigFamilies(): HasMany
    {
        return $this->hasMany(BigFamily::class);
    }
}
