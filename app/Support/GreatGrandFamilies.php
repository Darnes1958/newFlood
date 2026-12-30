<?php

namespace App\Support;

use App\Models\Victim;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * أجداد الأب والأم (المستوى الرابع) — نفس منطق great_counts القديم.
 */
class GreatGrandFamilies
{
    public static function treeSize(int $victimId): int
    {
        $grandChildren = Victim::query()
            ->where(fn ($q) => $q->where('father_id', $victimId)->orWhere('mother_id', $victimId))
            ->where('is_great_grandfather', false)
            ->where(fn ($q) => $q->where('is_grandfather', true)->orWhere('is_grandmother', true))
            ->pluck('id');

        $sumGrand = $grandChildren->sum(fn ($id) => LargestFamilies::grandTreeSize((int) $id));

        $parentChildren = Victim::query()
            ->where(fn ($q) => $q->where('father_id', $victimId)->orWhere('mother_id', $victimId))
            ->where(fn ($q) => $q->where('is_father', true)->orWhere('is_mother', true))
            ->where('is_grandfather', false)
            ->where('is_grandmother', false)
            ->where('is_great_grandfather', false)
            ->pluck('id');

        $sumParents = $parentChildren->sum(fn ($id) => LargestFamilies::parentTreeSize((int) $id));

        $leafKids = Victim::query()
            ->where(fn ($q) => $q->where('father_id', $victimId)->orWhere('mother_id', $victimId))
            ->where('is_father', false)
            ->where('is_mother', false)
            ->where('is_grandfather', false)
            ->where('is_grandmother', false)
            ->count();

        return $sumGrand + $sumParents + $leafKids + 1;
    }

    /**
     * كل من لديهم is_great_grandfather، مرتّبين بحجم الشجرة.
     *
     * @return array<int, array{id: int, name: string, tree_size: int, birth_year: ?int, image: ?string}>
     */
    public static function roots(): array
    {
        return Cache::remember('great_grand_families:roots:v2', 600, function () {
            return Victim::query()
                ->where('is_great_grandfather', true)
                ->get(['id', 'full_name', 'full_name_js', 'birth_year', 'image', 'images'])
                ->map(function (Victim $v) {
                    $images = collect($v->images ?? [])
                        ->when(filled($v->image), fn ($c) => $c->prepend($v->image))
                        ->filter()
                        ->values()
                        ->all();

                    return [
                        'id' => (int) $v->id,
                        'name' => $v->displayFullName(),
                        'tree_size' => self::treeSize((int) $v->id),
                        'birth_year' => $v->birth_year ? (int) $v->birth_year : null,
                        'image' => $images[0] ?? null,
                    ];
                })
                ->sortByDesc('tree_size')
                ->values()
                ->all();
        });
    }

    /** الأبناء / المرتبطون مباشرة (مثل Sons القديم). */
    public static function childrenQuery(int $greatId): Builder
    {
        return self::withFamilyRelations(
            Victim::query()->where(function ($q) use ($greatId) {
                $q->where('father_id', $greatId)
                    ->orWhere('mother_id', $greatId)
                    ->orWhere('grandfather_id', $greatId)
                    ->orWhere('grandmother_id', $greatId);
            })
        )->orderBy('id');
    }

    /**
     * أحفاد صاروا آباء/أمهات (المستوى التالي — GrandSons).
     */
    public static function grandSonsQuery(int $greatId): Builder
    {
        $fathers = Victim::query()
            ->where(fn ($q) => $q->where('father_id', $greatId)->orWhere('mother_id', $greatId))
            ->where(fn ($q) => $q->where('is_father', true)->orWhere('is_mother', true))
            ->pluck('id');

        if ($fathers->isEmpty()) {
            return Victim::query()->whereRaw('1 = 0');
        }

        return self::withFamilyRelations(
            Victim::query()
                ->where(fn ($q) => $q->whereIn('father_id', $fathers)->orWhereIn('mother_id', $fathers))
                ->where(fn ($q) => $q->where('is_father', true)->orWhere('is_mother', true))
        )->orderBy('id');
    }

    protected static function withFamilyRelations(Builder $query): Builder
    {
        return $query->with([
            'familyShow.country',
            'occupation',
            'talents',
            'father.familyShow',
            'mother.familyShow',
            'husband.familyShow',
            'wife.familyShow',
            'wife2',
            'hisSons.familyShow',
            'herSons.familyShow',
        ]);
    }

    public static function clearCache(): void
    {
        Cache::forget('great_grand_families:roots');
        Cache::forget('great_grand_families:roots:v2');
    }
}
