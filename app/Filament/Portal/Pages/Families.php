<?php

namespace App\Filament\Portal\Pages;

use App\Support\FamilyHierarchy;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use UnitEnum;

class Families extends Page
{
    protected string $view = 'filament.portal.pages.families';

    protected static string|UnitEnum|null $navigationGroup = 'الاطلاع';

    protected static ?string $navigationLabel = 'العائلات';

    protected static ?string $title = 'العائلات';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::UserGroup;

    protected static ?int $navigationSort = 5;

    protected static bool $shouldRegisterNavigation = true;

    protected ?string $heading = 'العائلات الليبية — طبقات ومجاميع';

    public ?int $tarkebaId = null;

    public ?string $tarkebaName = null;

    public ?int $tribeId = null;

    public ?string $tribeName = null;

    public ?int $bigFamilyId = null;

    public ?string $bigFamilyName = null;

    /** @var array<int, array{id: int, name: string, victims_count: int}> */
    public array $tarkebas = [];

    /** @var array<int, array{id: int, name: string, victims_count: int}> */
    public array $tribes = [];

    /** @var array<int, array{id: int, name: string, victims_count: int}> */
    public array $bigFamilies = [];

    /** @var array<int, array{id: int, name: string, victims_count: int}> */
    public array $familyShows = [];

    public function mount(): void
    {
        $this->tarkebas = $this->toRows(FamilyHierarchy::tarkebasWithCounts());
        $this->tribes = [];
        $this->bigFamilies = [];
        $this->familyShows = [];
    }

    public static function getNavigationLabel(): string
    {
        return 'العائلات';
    }

    public function getTitle(): string|Htmlable
    {
        return 'العائلات';
    }

    public function selectTarkeba(int $id, string $name): void
    {
        $this->tarkebaId = $id;
        $this->tarkebaName = $name;
        $this->tribeId = null;
        $this->tribeName = null;
        $this->bigFamilyId = null;
        $this->bigFamilyName = null;
        $this->tribes = $this->toRows(FamilyHierarchy::tribesForTarkeba($id));
        $this->bigFamilies = [];
        $this->familyShows = [];
    }

    public function selectTribe(int $id, string $name): void
    {
        if (! $this->tarkebaId) {
            return;
        }

        $this->tribeId = $id;
        $this->tribeName = $name;
        $this->bigFamilyId = null;
        $this->bigFamilyName = null;
        $this->bigFamilies = $this->toRows(FamilyHierarchy::bigFamiliesFor($this->tarkebaId, $id));
        $this->familyShows = [];
    }

    public function selectBigFamily(int $id, string $name): void
    {
        $this->bigFamilyId = $id;
        $this->bigFamilyName = $name;
        $this->familyShows = $this->toRows(FamilyHierarchy::familyShowsFor($id, $this->tribeId));
    }

    public function resetToTarkebas(): void
    {
        $this->tarkebaId = null;
        $this->tarkebaName = null;
        $this->tribeId = null;
        $this->tribeName = null;
        $this->bigFamilyId = null;
        $this->bigFamilyName = null;
        $this->tribes = [];
        $this->bigFamilies = [];
        $this->familyShows = [];
    }

    public function resetToTribes(): void
    {
        if (! $this->tarkebaId || ! $this->tarkebaName) {
            return;
        }

        $this->selectTarkeba($this->tarkebaId, $this->tarkebaName);
    }

    public function resetToBigFamilies(): void
    {
        if (! $this->tribeId || ! $this->tribeName) {
            return;
        }

        $this->selectTribe($this->tribeId, $this->tribeName);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, \Illuminate\Database\Eloquent\Model>  $items
     * @return array<int, array{id: int, name: string, victims_count: int}>
     */
    protected function toRows($items): array
    {
        return $items
            ->map(fn ($item): array => [
                'id' => (int) $item->id,
                'name' => (string) $item->name,
                'victims_count' => (int) ($item->victims_count ?? 0),
            ])
            ->values()
            ->all();
    }
}
