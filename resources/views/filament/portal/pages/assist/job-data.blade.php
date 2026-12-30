@php
    use App\Support\Media;
@endphp

<div style="text-align: center; justify-content: center;">
    @if($record->occupation)
        @php $url = Media::url($record->occupation->image); @endphp
        @if($url)
            <img
                src="{{ $url }}"
                alt="{{ $record->occupation->name }}"
                title="{{ $record->occupation->name }}"
                style="width: 26px; height: 26px; display: block; margin: 0 auto 2px; cursor: pointer;"
                x-on:click.stop="$dispatch('open-image-preview', { src: @js($url), title: @js($record->occupation->name) })"
            />
        @endif
        <p style="margin: 0; font-size: 0.85rem; line-height: 1.2;">{{ $record->occupation->name }}&nbsp;</p>
    @endif
</div>
