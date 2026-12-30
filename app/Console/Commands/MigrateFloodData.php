<?php

namespace App\Console\Commands;

use App\Enums\EastWest;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class MigrateFloodData extends Command
{
    protected $signature = 'flood:migrate-data
                            {--fresh : تفريغ جداول الوجهة قبل الترحيل}
                            {--chunk=500 : حجم دفعة ترحيل الضحايا}';

    protected $description = 'ترحيل البيانات من قاعدة Flood القديمة إلى newFlood';

    private string $old = 'flood_old';

    private string $new = 'sqlsrv';

    public function handle(): int
    {
        $this->info('بدء ترحيل البيانات: Flood → newFlood');

        try {
            DB::connection($this->old)->getPdo();
            DB::connection($this->new)->getPdo();
        } catch (Throwable $e) {
            $this->error('تعذر الاتصال بإحدى القاعدتين: '.$e->getMessage());

            return self::FAILURE;
        }

        if ($this->option('fresh')) {
            $this->warn('تفريغ جداول الوجهة...');
            $this->wipeDestination();
        }

        DB::connection($this->new)->transaction(function () {
            $this->migrateUsers();
            $this->migrateCountries();
            $this->migrateTarkebas();
            $this->migrateTribes();
            $this->migrateBigFamilies();
            $this->migrateFamilyShows();
            $this->migrateFamilies();
            $this->migrateAreas();
            $this->migrateRoads();
            $this->migrateStreets();
            $this->migrateOccupations();
            $this->migrateQualifications();
            $this->migrateTalents();
            $this->migrateVictims();
            $this->migrateVictimTalents();
        });

        $this->newLine();
        $this->info('اكتمل الترحيل.');
        $this->printCounts();

        return self::SUCCESS;
    }

    private function wipeDestination(): void
    {
        $tables = [
            'victim_talent',
            'victims',
            'talents',
            'qualifications',
            'occupations',
            'streets',
            'roads',
            'areas',
            'families',
            'family_shows',
            'big_families',
            'tribes',
            'tarkebas',
            'countries',
            'users',
        ];

        DB::connection($this->new)->table('sessions')->delete();
        DB::connection($this->new)->table('passkeys')->delete();

        foreach ($tables as $table) {
            DB::connection($this->new)->table($table)->delete();
            $this->line("  نُظّف: {$table}");
        }
    }

    private function withIdentityInsert(string $table, callable $callback): void
    {
        $db = DB::connection($this->new);
        $db->unprepared("SET IDENTITY_INSERT {$table} ON");

        try {
            $callback($db);
        } finally {
            $db->unprepared("SET IDENTITY_INSERT {$table} OFF");
        }
    }

    private function migrateUsers(): void
    {
        $rows = DB::connection($this->old)->table('users')->orderBy('id')->get();
        $this->withIdentityInsert('users', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('users')->insert([
                    'id' => $row->id,
                    'name' => $row->name,
                    'email' => $row->email,
                    'role' => 'editor',
                    'email_verified_at' => $row->email_verified_at ?? null,
                    'password' => $row->password,
                    'remember_token' => $row->remember_token ?? null,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('users: '.$rows->count());
    }

    private function migrateCountries(): void
    {
        $rows = DB::connection($this->old)->table('countries')->orderBy('id')->get();
        $this->withIdentityInsert('countries', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('countries')->insert([
                    'id' => $row->id,
                    'name' => $row->name,
                    'name_js' => $this->jsonOrNull($row->nameJs ?? null),
                    'short' => $row->short ?? null,
                    'image' => $row->image ?: null,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('countries: '.$rows->count());
    }

    private function migrateTarkebas(): void
    {
        $rows = DB::connection($this->old)->table('tarkebas')->orderBy('id')->get();
        $this->withIdentityInsert('tarkebas', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('tarkebas')->insert([
                    'id' => $row->id,
                    'name' => $row->name,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('tarkebas: '.$rows->count());
    }

    private function migrateTribes(): void
    {
        $rows = DB::connection($this->old)->table('tribes')->orderBy('id')->get();
        $this->withIdentityInsert('tribes', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('tribes')->insert([
                    'id' => $row->id,
                    'name' => $row->TriName,
                    'name_js' => $this->jsonOrNull($row->TriNameJs ?? null),
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('tribes: '.$rows->count());
    }

    private function migrateBigFamilies(): void
    {
        $rows = DB::connection($this->old)->table('big_families')->orderBy('id')->get();
        $this->withIdentityInsert('big_families', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('big_families')->insert([
                    'id' => $row->id,
                    'name' => $row->name,
                    'tarkeba_id' => $row->tarkeba_id,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('big_families: '.$rows->count());
    }

    private function migrateFamilyShows(): void
    {
        $rows = DB::connection($this->old)->table('familyshows')->orderBy('id')->get();
        $this->withIdentityInsert('family_shows', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('family_shows')->insert([
                    'id' => $row->id,
                    'name' => $row->name,
                    'name_js' => $this->jsonOrNull($row->nameJs ?? null),
                    'big_family_id' => $row->bigfamily_id,
                    'country_id' => $row->country_id,
                    'nation' => $row->nation,
                    'who' => $row->who,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('family_shows: '.$rows->count());
    }

    private function migrateFamilies(): void
    {
        $rows = DB::connection($this->old)->table('families')->orderBy('id')->get();
        $this->withIdentityInsert('families', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('families')->insert([
                    'id' => $row->id,
                    'name' => $row->FamName,
                    'family_show_id' => $row->familyshow_id,
                    'big_family_id' => $row->big_family_id,
                    'tribe_id' => $row->tribe_id,
                    'country_id' => $row->country_id,
                    'nation' => $row->nation,
                    'who' => $row->who,
                    'ok' => $row->ok,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('families: '.$rows->count());
    }

    private function migrateAreas(): void
    {
        $rows = DB::connection($this->old)->table('areas')->orderBy('id')->get();
        $this->withIdentityInsert('areas', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('areas')->insert([
                    'id' => $row->id,
                    'name' => $row->AreaName,
                    'name_js' => $this->jsonOrNull($row->AreaNameJs ?? null),
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('areas: '.$rows->count());
    }

    private function migrateRoads(): void
    {
        $rows = DB::connection($this->old)->table('roads')->orderBy('id')->get();
        $this->withIdentityInsert('roads', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('roads')->insert([
                    'id' => $row->id,
                    'name' => $row->name,
                    'name_js' => $this->jsonOrNull($row->nameJs ?? null),
                    'east_west' => $this->mapEastWest($row->east_west),
                    'image' => $row->image,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('roads: '.$rows->count());
    }

    private function migrateStreets(): void
    {
        $rows = DB::connection($this->old)->table('streets')->orderBy('id')->get();
        $this->withIdentityInsert('streets', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('streets')->insert([
                    'id' => $row->id,
                    'name' => $row->StrName,
                    'name_js' => $this->jsonOrNull($row->StrNameJs ?? null),
                    'area_id' => $row->area_id,
                    'road_id' => $row->road_id,
                    'building' => $row->building,
                    'image' => $row->image,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('streets: '.$rows->count());
    }

    private function migrateOccupations(): void
    {
        $rows = DB::connection($this->old)->table('jobs')->orderBy('id')->get();
        $this->withIdentityInsert('occupations', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('occupations')->insert([
                    'id' => $row->id,
                    'name' => $row->name,
                    'name_js' => $this->jsonOrNull($row->nameJs ?? null),
                    'job_type' => $row->jobType,
                    'image' => $row->image,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('occupations: '.$rows->count());
    }

    private function migrateQualifications(): void
    {
        $rows = DB::connection($this->old)->table('qualifications')->orderBy('id')->get();
        $this->withIdentityInsert('qualifications', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('qualifications')->insert([
                    'id' => $row->id,
                    'name' => $row->name,
                    'qualy_type' => $row->qualyType,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('qualifications: '.$rows->count());
    }

    private function migrateTalents(): void
    {
        $rows = DB::connection($this->old)->table('talent')->orderBy('id')->get();
        $this->withIdentityInsert('talents', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('talents')->insert([
                    'id' => $row->id,
                    'name' => $row->name,
                    'name_js' => $this->jsonOrNull($row->nameJs ?? null),
                    'talent_type' => $row->talentType,
                    'pre_name' => $row->preName ?? null,
                    'image' => $row->image,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('talents: '.$rows->count());
    }

    private function migrateVictims(): void
    {
        $chunk = (int) $this->option('chunk');
        $total = DB::connection($this->old)->table('victims')->count();
        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $userIds = DB::connection($this->new)->table('users')->pluck('id')->all();

        // المرحلة 1: إدخال السجلات بدون العلاقات الذاتية (تجنب ترتيب الإدراج)
        DB::connection($this->old)
            ->table('victims')
            ->orderBy('id')
            ->chunk($chunk, function ($rows) use ($bar, $userIds) {
                $this->withIdentityInsert('victims', function ($db) use ($rows, $userIds, $bar) {
                    foreach ($rows as $row) {
                        $userId = $row->user_id;
                        if ($userId !== null && ! in_array((int) $userId, array_map('intval', $userIds), true)) {
                            $userId = null;
                        }

                        $db->table('victims')->insert([
                            'id' => $row->id,
                            'legacy_id' => $row->id,
                            'name1' => $row->Name1,
                            'name2' => $row->Name2,
                            'name3' => $row->Name3,
                            'name4' => $row->Name4,
                            'other_name' => $row->otherName,
                            'full_name' => $row->FullName,
                            'name1_js' => $this->jsonOrNull($row->Name1Js),
                            'name2_js' => $this->jsonOrNull($row->Name2Js),
                            'name3_js' => $this->jsonOrNull($row->Name3Js),
                            'name4_js' => $this->jsonOrNull($row->Name4Js),
                            'other_name_js' => $this->jsonOrNull($row->otherNameJs),
                            'full_name_js' => $this->jsonOrNull($row->FullNameJs),
                            'family_id' => $row->family_id,
                            'family_show_id' => $row->familyshow_id,
                            'street_id' => $row->street_id,
                            'gender' => $this->mapGender($row->male),
                            'birth_year' => $row->year,
                            'husband_id' => null,
                            'wife_id' => null,
                            'wife2_id' => null,
                            'father_id' => null,
                            'mother_id' => null,
                            'grandfather_id' => null,
                            'grandmother_id' => null,
                            'is_father' => (bool) $row->is_father,
                            'is_mother' => (bool) $row->is_mother,
                            'is_grandfather' => (bool) $row->is_grandfather,
                            'is_grandmother' => (bool) $row->is_grandmother,
                            'is_great_grandfather' => (bool) $row->is_great_grandfather,
                            'occupation_id' => $row->job_id,
                            'qualification_id' => $row->qualification_id,
                            'notes' => $row->notes,
                            'notes_js' => $this->jsonOrNull($row->notesJs),
                            'is_guest' => (bool) $row->guests,
                            'died_at_work' => (bool) $row->inWork,
                            'died_rescuing' => (bool) $row->inSave,
                            'image' => $row->image,
                            'images' => $this->jsonOrNull($row->image2),
                            'user_id' => $userId,
                            'details' => $row->details,
                            'created_at' => $row->created_at,
                            'updated_at' => $row->updated_at,
                        ]);
                        $bar->advance();
                    }
                });
            });

        $bar->finish();
        $this->newLine();
        $this->info("victims: {$total} — تحديث العلاقات العائلية...");

        // المرحلة 2: تحديث الروابط الذاتية بعد اكتمال كل السجلات
        DB::connection($this->old)
            ->table('victims')
            ->orderBy('id')
            ->chunk($chunk, function ($rows) {
                $db = DB::connection($this->new);
                foreach ($rows as $row) {
                    $db->table('victims')->where('id', $row->id)->update([
                        'husband_id' => $row->husband_id,
                        'wife_id' => $row->wife_id,
                        'wife2_id' => $row->wife2_id,
                        'father_id' => $row->father_id,
                        'mother_id' => $row->mother_id,
                        'grandfather_id' => $row->grandfather_id,
                        'grandmother_id' => $row->grandmother_id,
                    ]);
                }
            });

        $this->info('تم ربط العلاقات العائلية.');
    }

    private function migrateVictimTalents(): void
    {
        $rows = DB::connection($this->old)->table('vic_talent')->orderBy('id')->get();
        $this->withIdentityInsert('victim_talent', function ($db) use ($rows) {
            foreach ($rows as $row) {
                $db->table('victim_talent')->insert([
                    'id' => $row->id,
                    'victim_id' => $row->victim_id,
                    'talent_id' => $row->talent_id,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });
        $this->info('victim_talent: '.$rows->count());
    }

    private function mapEastWest(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $value = trim((string) $value);

        return match ($value) {
            'شرق الوادي' => EastWest::EastOfValley->value,
            'غرب الوادي' => EastWest::WestOfValley->value,
            'وادي الناقة' => EastWest::WadiAlNaqa->value,
            'وادي درنه', 'وادي درنة' => EastWest::WadiDerna->value,
            'غير محدد' => EastWest::Unspecified->value,
            default => is_numeric($value) ? (int) $value : EastWest::Unspecified->value,
        };
    }

    private function mapGender(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $value = trim((string) $value);

        return match ($value) {
            'ذكر' => 'ذكر',
            'أنثي', 'أنثى' => 'أنثى',
            default => $value,
        };
    }

    private function jsonOrNull(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        $string = trim((string) $value);
        if ($string === '' || strcasecmp($string, 'null') === 0) {
            return null;
        }

        // إذا كان JSON صالحًا نمرره كما هو، وإلا نغلّفه كنص
        json_decode($string);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $string;
        }

        return json_encode($string, JSON_UNESCAPED_UNICODE);
    }

    private function printCounts(): void
    {
        $tables = [
            'users', 'countries', 'tarkebas', 'tribes', 'big_families', 'family_shows',
            'families', 'areas', 'roads', 'streets', 'occupations', 'qualifications',
            'talents', 'victims', 'victim_talent',
        ];

        $this->table(['الجدول', 'العدد'], collect($tables)->map(fn ($t) => [
            $t,
            DB::connection($this->new)->table($t)->count(),
        ])->all());
    }
}
