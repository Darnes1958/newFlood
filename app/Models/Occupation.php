<?php

namespace App\Models;

use App\Enums\JobType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Occupation extends Model
{
    protected $fillable = ['name', 'name_js', 'job_type', 'image'];

    protected function casts(): array
    {
        return [
            'name_js' => 'array',
            'job_type' => JobType::class,
        ];
    }

    public function victims(): HasMany
    {
        return $this->hasMany(Victim::class);
    }
}
