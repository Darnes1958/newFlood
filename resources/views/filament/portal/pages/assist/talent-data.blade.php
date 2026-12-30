@php
    use App\Support\Media;
@endphp

{{-- عمود المواهب: أيقونات فقط مرة واحدة (مثل العرض السابق) --}}
<div class="flex" style="align-items: center; justify-content: center; flex-wrap: wrap; gap: 2px;">
    @foreach($record->talents as $i => $talent)
        @if($i > 0)
            <span style="margin: 0 4px;">،</span>
        @endif
        @php $url = Media::url($talent->image); @endphp
        @if($url)
            <img
                src="{{ $url }}"
                alt="{{ $talent->name }}"
                title="{{ $talent->name }}"
                style="width: 28px; height: 28px; border-radius: 9999px; object-fit: cover; display: inline-block; cursor: pointer;"
                x-on:click.stop="$dispatch('open-image-preview', { src: @js($url), title: @js($talent->name) })"
            />
        @endif
    @endforeach
</div>
