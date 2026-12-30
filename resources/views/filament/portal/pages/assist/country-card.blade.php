@php
    use App\Support\Media;

    $flag = Media::url($record->image);
    $count = (int) ($record->victims_count ?? 0);
@endphp

<div class="country-card">
    <div class="country-card__flag">
        @if($flag)
            <img
                src="{{ $flag }}"
                alt="{{ $record->name }}"
                title="{{ $record->name }}"
            />
        @else
            <span class="country-card__short">{{ strtoupper((string) $record->short) }}</span>
        @endif
    </div>

    <div class="country-card__name">{{ $record->name }}</div>

    <div class="country-card__count">
        <span class="country-card__number">{{ number_format($count) }}</span>
        <span class="country-card__label">ضحية</span>
    </div>
</div>
