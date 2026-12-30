@php
    use App\Support\Media;

    $paths = collect($record->images ?? [])
        ->when(filled($record->image), fn ($c) => $c->prepend($record->image))
        ->filter()
        ->unique()
        ->values();

    $urls = $paths
        ->map(fn ($path) => Media::url(is_string($path) ? $path : null))
        ->filter()
        ->values();
@endphp

<div class="flex flex-wrap items-center justify-center gap-4 py-2">
    @forelse ($urls as $url)
        <img
            src="{{ $url }}"
            alt="{{ $record->displayFullName() }}"
            style="max-width: min(100%, 420px); max-height: 70vh; width: auto; height: auto; object-fit: contain; border-radius: 0.75rem; box-shadow: 0 8px 24px rgba(0,0,0,.12);"
        />
    @empty
        <p class="text-sm text-gray-500">لا توجد صورة</p>
    @endforelse
</div>
