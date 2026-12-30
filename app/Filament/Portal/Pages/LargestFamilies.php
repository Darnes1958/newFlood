<?php

namespace App\Filament\Portal\Pages;

use App\Support\LargestFamilies as LargestFamiliesSupport;
use App\Support\Media;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection;
use UnitEnum;

class LargestFamilies extends Page
{
    protected string $view = 'filament.portal.pages.largest-families';

    protected static string|UnitEnum|null $navigationGroup = 'الاطلاع';

    protected static ?string $navigationLabel = 'أكبر الأسر';

    protected static ?string $title = 'أكبر الأسر';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::UserCircle;

    protected static ?int $navigationSort = 6;

    protected static bool $shouldRegisterNavigation = true;

    protected ?string $heading = 'أكبر الأسر المتواصلة';

    /** @var array<int, array{id: int, name: string, tree_size: int, gender: string, spouse: ?string, image: ?string}> */
    public array $roots = [];

    public ?int $selectedId = null;

    public ?string $selectedName = null;

    public string $search = '';

    public string $detailSearch = '';

    public function mount(): void
    {
        $this->roots = LargestFamiliesSupport::top(5);

        if ($this->roots !== []) {
            $this->selectRoot($this->roots[0]['id'], $this->roots[0]['name']);
        }
    }

    public static function getNavigationLabel(): string
    {
        return 'أكبر الأسر';
    }

    public function getTitle(): string|Htmlable
    {
        return 'أكبر الأسر';
    }

    public function selectRoot(int $id, string $name): void
    {
        $this->selectedId = $id;
        $this->selectedName = $name;
        $this->detailSearch = '';
    }

    /**
     * @return array<int, array{id: int, name: string, tree_size: int, gender: string, spouse: ?string, image: ?string}>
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

    public function getDescendantsProperty(): Collection
    {
        if (! $this->selectedId) {
            return collect();
        }

        $query = LargestFamiliesSupport::descendantsQuery($this->selectedId);

        $q = trim($this->detailSearch);
        if ($q !== '') {
            $query->where(function ($builder) use ($q) {
                $builder->where('full_name', 'like', "%{$q}%")
                    ->orWhere('name1', 'like', "%{$q}%")
                    ->orWhere('name2', 'like', "%{$q}%")
                    ->orWhere('name4', 'like', "%{$q}%");
            });
        }

        return $query->get();
    }

    public function imageUrl(?string $path): ?string
    {
        return Media::url($path);
    }
}
