<?php

namespace App\Support;

use App\Models\BigFamily;
use App\Models\FamilyShow;
use App\Models\Tarkeba;
use App\Models\Tribe;
use App\Models\Victim;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * مجاميع العائلات الليبية.
 *
 * الانتماء للتركيبة/العائلة الكبرى يُحسب دائماً عبر:
 * الضحية → عائلة العرض (family_show) → العائلة الكبرى → التركيبة
 * والقبيلة تُؤخذ من سجل العائلة (family.tribe_id) فقط للتصنيف،
 * حتى لا يحدث تضارب عند اختلاف big_family بين العائلة وعائلة العرض.
 */
class FamilyHierarchy
{
    public const LIBYA = 1;

    /** صف اصطناعي لمن بلا قبيلة */
    public const NO_TRIBE_ID = 0;

    public static function libyanVictimsQuery(): Builder
    {
        return Victim::query()
            ->whereHas('familyShow', fn (Builder $q) => $q->where('country_id', self::LIBYA));
    }

    /**
     * ضحايا ليبيون ضمن تركيبة عبر عائلة العرض.
     */
    protected static function victimsInTarkebaQuery(int $tarkebaId): Builder
    {
        return Victim::query()
            ->join('family_shows', 'family_shows.id', '=', 'victims.family_show_id')
            ->join('big_families', 'big_families.id', '=', 'family_shows.big_family_id')
            ->where('family_shows.country_id', self::LIBYA)
            ->where('big_families.tarkeba_id', $tarkebaId);
    }

    public static function tarkebasWithCounts(): Collection
    {
        $counts = Victim::query()
            ->join('family_shows', 'family_shows.id', '=', 'victims.family_show_id')
            ->join('big_families', 'big_families.id', '=', 'family_shows.big_family_id')
            ->where('family_shows.country_id', self::LIBYA)
            ->whereNotNull('big_families.tarkeba_id')
            ->groupBy('big_families.tarkeba_id')
            ->select('big_families.tarkeba_id', DB::raw('COUNT(victims.id) as victims_count'))
            ->pluck('victims_count', 'tarkeba_id');

        return Tarkeba::query()
            ->orderBy('name')
            ->get()
            ->map(function (Tarkeba $t) use ($counts) {
                $t->setAttribute('victims_count', (int) ($counts[$t->id] ?? 0));

                return $t;
            })
            ->filter(fn (Tarkeba $t) => $t->victims_count > 0)
            ->sortByDesc('victims_count')
            ->values();
    }

    public static function tribesForTarkeba(int $tarkebaId): Collection
    {
        $counts = self::victimsInTarkebaQuery($tarkebaId)
            ->leftJoin('families', 'families.id', '=', 'victims.family_id')
            ->whereNotNull('families.tribe_id')
            ->groupBy('families.tribe_id')
            ->select('families.tribe_id', DB::raw('COUNT(victims.id) as victims_count'))
            ->pluck('victims_count', 'tribe_id');

        $rows = collect();

        if ($counts->isNotEmpty()) {
            $rows = Tribe::query()
                ->whereIn('id', $counts->keys())
                ->orderBy('name')
                ->get()
                ->map(function (Tribe $t) use ($counts) {
                    $t->setAttribute('victims_count', (int) ($counts[$t->id] ?? 0));

                    return $t;
                });
        }

        $unclassified = (int) self::victimsInTarkebaQuery($tarkebaId)
            ->leftJoin('families', 'families.id', '=', 'victims.family_id')
            ->where(function ($q) {
                $q->whereNull('victims.family_id')
                    ->orWhereNull('families.tribe_id');
            })
            ->count();

        if ($unclassified > 0) {
            $synthetic = new Tribe([
                'name' => 'بدون تصنيف قبيلة',
            ]);
            $synthetic->id = self::NO_TRIBE_ID;
            $synthetic->setAttribute('victims_count', $unclassified);
            $rows->push($synthetic);
        }

        return $rows->sortByDesc('victims_count')->values();
    }

    public static function bigFamiliesFor(int $tarkebaId, int $tribeId): Collection
    {
        $query = self::victimsInTarkebaQuery($tarkebaId)
            ->leftJoin('families', 'families.id', '=', 'victims.family_id')
            ->whereNotNull('family_shows.big_family_id');

        if ($tribeId === self::NO_TRIBE_ID) {
            $query->where(function ($q) {
                $q->whereNull('victims.family_id')
                    ->orWhereNull('families.tribe_id');
            });
        } else {
            $query->where('families.tribe_id', $tribeId);
        }

        $counts = $query
            ->groupBy('family_shows.big_family_id')
            ->select('family_shows.big_family_id', DB::raw('COUNT(victims.id) as victims_count'))
            ->pluck('victims_count', 'big_family_id');

        if ($counts->isEmpty()) {
            return collect();
        }

        return BigFamily::query()
            ->whereIn('id', $counts->keys())
            ->orderBy('name')
            ->get()
            ->map(function (BigFamily $b) use ($counts) {
                $b->setAttribute('victims_count', (int) ($counts[$b->id] ?? 0));

                return $b;
            })
            ->sortByDesc('victims_count')
            ->values();
    }

    public static function familyShowsFor(int $bigFamilyId, ?int $tribeId = null): Collection
    {
        $query = Victim::query()
            ->join('family_shows', 'family_shows.id', '=', 'victims.family_show_id')
            ->where('family_shows.country_id', self::LIBYA)
            ->where('family_shows.big_family_id', $bigFamilyId);

        if ($tribeId !== null) {
            $query->leftJoin('families', 'families.id', '=', 'victims.family_id');

            if ($tribeId === self::NO_TRIBE_ID) {
                $query->where(function ($q) {
                    $q->whereNull('victims.family_id')
                        ->orWhereNull('families.tribe_id');
                });
            } else {
                $query->where('families.tribe_id', $tribeId);
            }
        }

        $counts = $query
            ->groupBy('family_shows.id')
            ->select('family_shows.id', DB::raw('COUNT(victims.id) as victims_count'))
            ->pluck('victims_count', 'id');

        if ($counts->isEmpty()) {
            return collect();
        }

        return FamilyShow::query()
            ->whereIn('id', $counts->keys())
            ->orderBy('name')
            ->get()
            ->map(function (FamilyShow $f) use ($counts) {
                $f->setAttribute('victims_count', (int) ($counts[$f->id] ?? 0));

                return $f;
            })
            ->sortByDesc('victims_count')
            ->values();
    }
}
