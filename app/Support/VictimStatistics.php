<?php

namespace App\Support;

use App\Enums\EastWest;
use App\Enums\Gender;
use App\Models\Country;
use App\Models\FamilyShow;
use App\Models\Street;
use App\Models\Victim;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class VictimStatistics
{
    public const FLOOD_YEAR = 2023;

    public static function remember(string $key, callable $callback, int $seconds = 300): mixed
    {
        return Cache::remember('victim_stats:'.$key, $seconds, $callback);
    }

    public static function overview(): array
    {
        return self::remember('overview', function (): array {
            $total = Victim::query()->count();
            $libyans = Victim::query()
                ->whereHas('familyShow', fn ($q) => $q->where('country_id', 1))
                ->count();
            $foreigners = max(0, $total - $libyans);
            $males = Victim::query()->where('gender', Gender::Male)->count();
            $females = Victim::query()->where('gender', Gender::Female)->count();

            return [
                'total' => $total,
                'libyans' => $libyans,
                'foreigners' => $foreigners,
                'males' => $males,
                'females' => $females,
                'fathers' => Victim::query()->where('is_father', true)->count(),
                'mothers' => Victim::query()->where('is_mother', true)->count(),
                'grandfathers' => Victim::query()->where('is_grandfather', true)->count(),
                'grandmothers' => Victim::query()->where('is_grandmother', true)->count(),
                'guests' => Victim::query()->where('is_guest', true)->count(),
                'died_at_work' => Victim::query()->where('died_at_work', true)->count(),
                'died_rescuing' => Victim::query()->where('died_rescuing', true)->count(),
                'with_image' => Victim::query()
                    ->where(function ($q) {
                        $q->whereNotNull('image')->where('image', '!=', '')
                            ->orWhereNotNull('images');
                    })
                    ->count(),
            ];
        });
    }

    /**
     * @return array{labels: list<string>, data: list<int>}
     */
    public static function byGender(): array
    {
        $o = self::overview();

        return [
            'labels' => ['ذكور', 'إناث'],
            'data' => [$o['males'], $o['females']],
        ];
    }

    /**
     * @return array{labels: list<string>, data: list<int>}
     */
    public static function byFamilyRole(): array
    {
        $o = self::overview();

        return [
            'labels' => ['آباء', 'أمهات', 'أجداد', 'جدات'],
            'data' => [
                $o['fathers'],
                $o['mothers'],
                $o['grandfathers'],
                $o['grandmothers'],
            ],
        ];
    }

    /**
     * توزيع حسب موقع الطريق (شرق/غرب/وادي...).
     *
     * @return array{labels: list<string>, data: list<int>}
     */
    public static function byLocation(): array
    {
        return self::remember('by_location', function (): array {
            $rows = Victim::query()
                ->join('streets', 'streets.id', '=', 'victims.street_id')
                ->join('roads', 'roads.id', '=', 'streets.road_id')
                ->select('roads.east_west', DB::raw('COUNT(*) as aggregate'))
                ->groupBy('roads.east_west')
                ->pluck('aggregate', 'east_west');

            $labels = [];
            $data = [];

            foreach (EastWest::cases() as $case) {
                $count = (int) ($rows[$case->value] ?? 0);
                if ($count === 0 && $case === EastWest::Unspecified) {
                    continue;
                }
                $labels[] = $case->label();
                $data[] = $count;
            }

            $withoutStreet = Victim::query()->whereNull('street_id')->count();
            if ($withoutStreet > 0) {
                $labels[] = 'بدون عنوان';
                $data[] = $withoutStreet;
            }

            return compact('labels', 'data');
        });
    }

    /**
     * @return array{labels: list<string>, data: list<int>}
     */
    public static function byCountry(): array
    {
        return self::remember('by_country', function (): array {
            $rows = Country::query()
                ->select('countries.name')
                ->selectRaw('COUNT(victims.id) as aggregate')
                ->join('family_shows', 'family_shows.country_id', '=', 'countries.id')
                ->join('victims', 'victims.family_show_id', '=', 'family_shows.id')
                ->groupBy('countries.id', 'countries.name')
                ->orderByDesc('aggregate')
                ->get();

            return [
                'labels' => $rows->pluck('name')->all(),
                'data' => $rows->pluck('aggregate')->map(fn ($n) => (int) $n)->all(),
            ];
        });
    }

    /**
     * فئات عمرية وقت الفيضان (2023).
     *
     * @return array{labels: list<string>, data: list<int>}
     */
    public static function byAgeGroup(): array
    {
        return self::remember('by_age_group', function (): array {
            $year = self::FLOOD_YEAR;
            $groups = [
                'أطفال (0–12)' => [$year - 12, $year],
                'يافعون (13–17)' => [$year - 17, $year - 13],
                'شباب (18–30)' => [$year - 30, $year - 18],
                'بالغون (31–50)' => [$year - 50, $year - 31],
                'متوسطو العمر (51–65)' => [$year - 65, $year - 51],
                'كبار السن (66+)' => [1800, $year - 66],
            ];

            $labels = [];
            $data = [];

            foreach ($groups as $label => [$from, $to]) {
                $labels[] = $label;
                $data[] = Victim::query()
                    ->whereNotNull('birth_year')
                    ->whereBetween('birth_year', [$from, $to])
                    ->count();
            }

            $unknown = Victim::query()
                ->where(fn ($q) => $q->whereNull('birth_year')->orWhere('birth_year', 0))
                ->count();

            if ($unknown > 0) {
                $labels[] = 'غير معروف';
                $data[] = $unknown;
            }

            return compact('labels', 'data');
        });
    }

    /**
     * @return array{labels: list<string>, data: list<int>}
     */
    public static function byBirthDecade(): array
    {
        return self::remember('by_birth_decade', function (): array {
            $driver = DB::connection()->getDriverName();

            if ($driver === 'sqlsrv') {
                $decadeExpr = '(CAST(birth_year AS INT) / 10) * 10';
            } else {
                $decadeExpr = '(CAST(birth_year AS UNSIGNED) DIV 10) * 10';
            }

            $rows = Victim::query()
                ->whereNotNull('birth_year')
                ->where('birth_year', '>', 0)
                ->selectRaw("{$decadeExpr} as decade, COUNT(*) as aggregate")
                ->groupByRaw($decadeExpr)
                ->orderBy('decade')
                ->get();

            return [
                'labels' => $rows->map(fn ($r) => ((int) $r->decade).'–'.((int) $r->decade + 9))->all(),
                'data' => $rows->pluck('aggregate')->map(fn ($n) => (int) $n)->all(),
            ];
        });
    }

    public static function topFamilyShows(int $limit = 10): Collection
    {
        // لا نخزّن نماذج Eloquent في الكاش (تسبب Incomplete Class)
        return FamilyShow::query()
            ->with('country')
            ->withCount('victims')
            ->orderByDesc('victims_count')
            ->limit($limit)
            ->get(['id', 'name', 'country_id']);
    }

    public static function topStreets(int $limit = 10): Collection
    {
        return Street::query()
            ->with(['area', 'road'])
            ->withCount('victims')
            ->whereHas('victims')
            ->orderByDesc('victims_count')
            ->limit($limit)
            ->get(['id', 'name', 'area_id', 'road_id']);
    }

    public static function clearCache(): void
    {
        foreach ([
            'overview',
            'by_location',
            'by_country',
            'by_age_group',
            'by_birth_decade',
            'top_family_shows_10',
            'top_family_shows_12',
            'top_streets_10',
            'top_streets_12',
        ] as $key) {
            Cache::forget('victim_stats:'.$key);
        }
    }
}
