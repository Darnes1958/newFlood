<?php

namespace App\Models;

use App\Enums\TalentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Talent extends Model
{
    protected $table = 'talents';

    protected $fillable = [
        'name',
        'name_js',
        'talent_type',
        'pre_name',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'name_js' => 'array',
            'talent_type' => TalentType::class,
        ];
    }

    public function victims(): BelongsToMany
    {
        return $this->belongsToMany(Victim::class, 'victim_talent')
            ->withTimestamps();
    }
}
