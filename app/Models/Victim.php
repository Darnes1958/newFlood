<?php

namespace App\Models;

use App\Enums\Gender;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Victim extends Model
{
    protected $fillable = [
        'legacy_id',
        'name1',
        'name2',
        'name3',
        'name4',
        'other_name',
        'full_name',
        'name1_js',
        'name2_js',
        'name3_js',
        'name4_js',
        'other_name_js',
        'full_name_js',
        'family_id',
        'family_show_id',
        'street_id',
        'gender',
        'birth_year',
        'husband_id',
        'wife_id',
        'wife2_id',
        'father_id',
        'mother_id',
        'grandfather_id',
        'grandmother_id',
        'is_father',
        'is_mother',
        'is_grandfather',
        'is_grandmother',
        'is_great_grandfather',
        'occupation_id',
        'qualification_id',
        'notes',
        'notes_js',
        'is_guest',
        'died_at_work',
        'died_rescuing',
        'image',
        'images',
        'user_id',
        'details',
    ];

    protected function casts(): array
    {
        return [
            'name1_js' => 'array',
            'name2_js' => 'array',
            'name3_js' => 'array',
            'name4_js' => 'array',
            'other_name_js' => 'array',
            'full_name_js' => 'array',
            'notes_js' => 'array',
            'images' => 'array',
            'gender' => Gender::class,
            'is_father' => 'boolean',
            'is_mother' => 'boolean',
            'is_grandfather' => 'boolean',
            'is_grandmother' => 'boolean',
            'is_great_grandfather' => 'boolean',
            'is_guest' => 'boolean',
            'died_at_work' => 'boolean',
            'died_rescuing' => 'boolean',
        ];
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function familyShow(): BelongsTo
    {
        return $this->belongsTo(FamilyShow::class);
    }

    public function street(): BelongsTo
    {
        return $this->belongsTo(Street::class);
    }

    public function occupation(): BelongsTo
    {
        return $this->belongsTo(Occupation::class);
    }

    public function qualification(): BelongsTo
    {
        return $this->belongsTo(Qualification::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function talents(): BelongsToMany
    {
        return $this->belongsToMany(Talent::class, 'victim_talent')
            ->withTimestamps();
    }

    public function father(): BelongsTo
    {
        return $this->belongsTo(self::class, 'father_id');
    }

    public function mother(): BelongsTo
    {
        return $this->belongsTo(self::class, 'mother_id');
    }

    public function grandfather(): BelongsTo
    {
        return $this->belongsTo(self::class, 'grandfather_id');
    }

    public function grandmother(): BelongsTo
    {
        return $this->belongsTo(self::class, 'grandmother_id');
    }

    public function husband(): BelongsTo
    {
        return $this->belongsTo(self::class, 'husband_id');
    }

    public function wife(): BelongsTo
    {
        return $this->belongsTo(self::class, 'wife_id');
    }

    public function wife2(): BelongsTo
    {
        return $this->belongsTo(self::class, 'wife2_id');
    }

    /** الأبناء عبر الأب */
    public function childrenAsFather(): HasMany
    {
        return $this->hasMany(self::class, 'father_id');
    }

    /** الأبناء عبر الأم */
    public function childrenAsMother(): HasMany
    {
        return $this->hasMany(self::class, 'mother_id');
    }

    /** توافق مع شاشات النظام القديم */
    public function hisSons(): HasMany
    {
        return $this->childrenAsFather();
    }

    public function herSons(): HasMany
    {
        return $this->childrenAsMother();
    }

    public function hisFather(): BelongsTo
    {
        return $this->father();
    }

    public function hisMother(): BelongsTo
    {
        return $this->mother();
    }

    public function isMale(): bool
    {
        return $this->gender === Gender::Male;
    }

    public function isFemale(): bool
    {
        return $this->gender === Gender::Female;
    }

    /**
     * يعرض النص العربي من حقل JSON للترجمة، مع احتياطي للحقل العادي.
     */
    public function t(?array $js, ?string $fallback = null): string
    {
        if (is_array($js)) {
            $value = $js['ar'] ?? $js['en'] ?? null;
            if (filled($value)) {
                return (string) $value;
            }
        }

        return (string) ($fallback ?? '');
    }

    public function displayFullName(): string
    {
        return $this->t($this->full_name_js, $this->full_name);
    }

    public function displayName1(): string
    {
        return $this->t($this->name1_js, $this->name1);
    }

    public function displayName2(): string
    {
        return $this->t($this->name2_js, $this->name2);
    }

    public function displayName3(): string
    {
        return $this->t($this->name3_js, $this->name3);
    }

    public function displayName4(): string
    {
        return $this->t($this->name4_js, $this->name4);
    }

    public function displayOtherName(): string
    {
        return $this->t($this->other_name_js, $this->other_name);
    }

    public function displayNotes(): string
    {
        return $this->t($this->notes_js, $this->notes);
    }
}
