<?php

namespace App\Support;

use App\Models\Victim;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * أكبر الأسر المتواصلة (جد/جدة → أبناء → أحفاد) بنفس منطق العرض القديم grand_counts.
 */
class LargestFamilies
{
    public static function parentTreeSize(int $victimId): int
    {
        $kids = Victim::query()
            ->where(fn ($q) => $q->where('father_id', $victimId)->orWhere('mother_id', $victimId))
            ->count();

        $spouses = Victim::query()
            ->where(fn ($q) => $q->where('husband_id', $victimId)->orWhere('wife_id', $victimId))
            ->count();

        return $kids + $spouses + 1;
    }

    public static function grandTreeSize(int $victimId): int
    {
        $parentChildren = Victim::query()
            ->where(fn ($q) => $q->where('father_id', $victimId)->orWhere('mother_id', $victimId))
            ->where(fn ($q) => $q->where('is_father', true)->orWhere('is_mother', true))
            ->where('is_grandfather', false)
            ->where('is_grandmother', false)
            ->where('is_great_grandfather', false)
            ->pluck('id');

        $sumParents = $parentChildren->sum(fn ($id) => self::parentTreeSize((int) $id));

        $leafKids = Victim::query()
            ->where(fn ($q) => $q->where('father_id', $victimId)->orWhere('mother_id', $victimId))
            ->where('is_father', false)
            ->where('is_mother', false)
            ->count();

        $spouses = Victim::query()
            ->where(fn ($q) => $q->where('husband_id', $victimId)->orWhere('wife_id', $victimId))
            ->count();

        $asGrandRef = Victim::query()
            ->where(fn ($q) => $q->where('grandfather_id', $victimId)->orWhere('grandmother_id', $victimId))
            ->count();

        return $sumParents + $leafKids + $spouses + $asGrandRef + 1;
    }

    /**
     * أكبر الشجيرات (افتراضياً top 5).
     *
     * @return array<int, array{id: int, name: string, tree_size: int, gender: string, spouse: ?string, image: ?string}>
     */
    public static function top(int $limit = 5): array
    {
        return Cache::remember("largest_families:top:{$limit}", 600, function () use ($limit) {
            $roots = Victim::query()
                ->where('is_great_grandfather', false)
                ->where(fn ($q) => $q->where('is_grandfather', true)->orWhere('is_grandmother', true))
                ->with(['wife', 'husband'])
                ->get(['id', 'full_name', 'full_name_js', 'gender', 'wife_id', 'husband_id', 'image', 'images']);

            $rows = $roots->map(function (Victim $v) {
                $spouse = null;
                if ($v->isMale() && $v->wife) {
                    $spouse = 'زوجته: '.$v->wife->displayFullName();
                } elseif ($v->isFemale() && $v->husband) {
                    $spouse = 'زوجها: '.$v->husband->displayFullName();
                }

                $images = collect($v->images ?? [])
                    ->when(filled($v->image), fn ($c) => $c->prepend($v->image))
                    ->filter()
                    ->values()
                    ->all();

                return [
                    'id' => (int) $v->id,
                    'name' => $v->displayFullName(),
                    'tree_size' => self::grandTreeSize((int) $v->id),
                    'gender' => $v->gender?->value ?? '',
                    'spouse' => $spouse,
                    'image' => $images[0] ?? null,
                ];
            })
                ->sortByDesc('tree_size')
                ->take($limit)
                ->values()
                ->all();

            return $rows;
        });
    }

    /**
     * أبناء/أحفاد الشجرة للعرض التفصيلي (مثل الشاشة القديمة).
     */
    public static function descendantsQuery(int $grandId)
    {
        return Victim::query()
            ->where(function ($q) use ($grandId) {
                $q->where('father_id', $grandId)
                    ->orWhere('mother_id', $grandId)
                    ->orWhere('grandfather_id', $grandId)
                    ->orWhere('grandmother_id', $grandId);
            })
            ->with([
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
            ])
            ->orderBy('id');
    }

    public static function clearCache(): void
    {
        Cache::forget('largest_families:top:5');
        Cache::forget('largest_families:top:10');
    }
}
