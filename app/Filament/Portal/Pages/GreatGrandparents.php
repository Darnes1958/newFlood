<?php

namespace App\Filament\Portal\Pages;

use App\Support\GreatGrandFamilies;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection;
use UnitEnum;

class GreatGrandparents extends Page
{
    protected string $view = 'filament.portal.pages.great-grandparents';

    protected static string|UnitEnum|null $navigationGroup = 'الاطلاع';

    protected static ?string $navigationLabel = 'أجداد الأب والأم';

    protected static ?string $title = 'أجداد الأب والأم';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?int $navigationSort = 7;

    protected static bool $shouldRegisterNavigation = true;

    protected ?string $heading = 'أجداد الأب والأم';

    /** @var array<int, array{id: int, name: string, tree_size: int, image: ?string}> */
    public array $roots = [];

    public ?int $selectedId = null;

    public ?string $selectedName = null;

    public string $search = '';

    public string $childrenSearch = '';

    public string $grandSonsSearch = '';

    public function mount(): void
    {
        $this->roots = GreatGrandFamilies::roots();

        if ($this->roots !== []) {
            $this->selectRoot($this->roots[0]['id'], $this->roots[0]['name']);
        }
    }

    public static function getNavigationLabel(): string
    {
        return 'أجداد الأب والأم';
    }

    public function getTitle(): string|Htmlable
    {
        return 'أجداد الأب والأم';
    }

    public function selectRoot(int $id, string $name): void
    {
        $this->selectedId = $id;
        $this->selectedName = $name;
        $this->childrenSearch = '';
        $this->grandSonsSearch = '';
    }

    /**
     * @return array<int, array{id: int, name: string, tree_size: int, image: ?string}>
     */
    public function getFilteredRootsProperty(): array
    {
        $q = trim($this->search);
        if ($q === '') {
            return $this->roots;
        }

        return array_values(array_filter(
            $this->roots,
            fn (array $row) => str_contains($row['name'], $q)
        ));
    }

    public function getChildrenProperty(): Collection
    {
        if (! $this->selectedId) {
            return collect();
        }

        $query = GreatGrandFamilies::childrenQuery($this->selectedId);
        $q = trim($this->childrenSearch);
        if ($q !== '') {
            $query->where(function ($builder) use ($q) {
                $builder->where('full_name', 'like', "%{$q}%")
                    ->orWhere('name1', 'like', "%{$q}%")
                    ->orWhere('name4', 'like', "%{$q}%");
            });
        }

        return $query->get();
    }

    public function getGrandSonsProperty(): Collection
    {
        if (! $this->selectedId) {
            return collect();
        }

        $query = GreatGrandFamilies::grandSonsQuery($this->selectedId);
        $q = trim($this->grandSonsSearch);
        if ($q !== '') {
            $query->where(function ($builder) use ($q) {
                $builder->where('full_name', 'like', "%{$q}%")
                    ->orWhere('name1', 'like', "%{$q}%")
                    ->orWhere('name4', 'like', "%{$q}%");
            });
        }

        return $query->get();
    }
}
