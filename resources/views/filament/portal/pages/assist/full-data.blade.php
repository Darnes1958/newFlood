@php
    use App\Support\Media;

    $flagImg = function (?string $path): ?string {
        $url = Media::url($path);

        if (! $url) {
            return null;
        }

        return '<img src="'.e($url).'" alt="" class="victim-flag" style="width: 22px; height: 16px; object-fit: cover; display: inline-block; vertical-align: middle; margin-inline-start: 4px;" />';
    };

    $differentCountryFlag = function ($related) use ($record, $flagImg): string {
        if (
            ! $related?->familyShow?->country_id
            || ! $record->familyShow?->country_id
            || $related->familyShow->country_id === $record->familyShow->country_id
        ) {
            return '';
        }

        return $flagImg($related->familyShow->country?->image) ?? '';
    };
@endphp

<div class="victim-full-data" style="line-height: 1.35; font-size: 0.9rem;">
    <div style="display: block;">
        @if($record->hisFather)
            <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
        @endif

        @if($record->isMale())
            @if($record->is_great_grandfather)
                <span style="color: #450a0a;">جد الأب : </span>
            @elseif($record->is_grandfather)
                <span style="color: #450a0a;">الجد :&nbsp;&nbsp; </span>
            @elseif($record->is_father)
                <span style="color: #a16207;">الأب :&nbsp;&nbsp; </span>
            @elseif($record->wife_id)
                <span style="color: #1d4ed8;">الزوج :&nbsp;&nbsp; </span>
            @endif
        @endif

        @if($record->isFemale())
            @if($record->is_grandmother)
                <span style="color: aqua;">الجدة : &nbsp;&nbsp;</span>
            @elseif($record->is_mother)
                <span style="color: aqua;">الأم : &nbsp;&nbsp;</span>
            @elseif($record->husband_id)
                <span style="color: #6b21a8;">الزوجة :&nbsp;&nbsp; </span>
            @endif
        @endif

        @if($record->is_father)
            <span style="color: #b45309; font-weight: 700;">{{ $record->displayFullName() }}</span>
        @elseif($record->is_mother)
            <span style="color: #15803d; font-weight: 700;">{{ $record->displayFullName() }}</span>
        @else
            <span style="font-weight: 700; color: #111827;">{{ $record->displayFullName() }}</span>
        @endif

        @if(filled($record->other_name) || filled($record->displayOtherName()))
            <span style="color: #9f1239; font-weight: 700;">
                &nbsp; [{{ $record->displayOtherName() ?: $record->other_name }}]&nbsp;
            </span>
        @endif

        @foreach($record->talents as $talent)
            @php $talentUrl = Media::url($talent->image); @endphp
            @if($talentUrl)
                <img
                    src="{{ $talentUrl }}"
                    alt=""
                    style="width: 22px; height: 22px; border-radius: 9999px; object-fit: cover; display: inline-block; vertical-align: middle; margin-inline-start: 2px;"
                />
            @endif
        @endforeach

        @php $jobUrl = Media::url($record->occupation?->image); @endphp
        @if($jobUrl)
            <img
                src="{{ $jobUrl }}"
                alt=""
                style="width: 20px; height: 20px; display: inline-block; vertical-align: middle; margin-inline-start: 2px;"
            />
        @endif
    </div>

    @if(! $record->hisFather && $record->hisMother)
        <div style="display: block; white-space: normal;">
            @if($record->isMale())
                <span style="color: #15803d; font-weight: 700;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;والدته :&nbsp;</span>
            @else
                <span style="color: #15803d; font-weight: 700;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;والدتها :&nbsp;</span>
            @endif
            <span style="white-space: nowrap;">
                <span style="color: #111827;">{{ $record->hisMother->displayFullName() }}</span>{!! $differentCountryFlag($record->hisMother) !!}
            </span>
        </div>
    @endif

    @if($record->husband)
        <div style="display: block; white-space: normal;">
            <span style="color: #b45309; font-weight: 700;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;زوجها :&nbsp;</span>
            <span style="white-space: nowrap;">
                <span style="color: #111827;">{{ $record->husband->displayFullName() }}</span>{!! $differentCountryFlag($record->husband) !!}
            </span>
        </div>
    @endif

    @if($record->wife)
        <div style="display: block; white-space: normal;">
            <span style="color: #15803d; font-weight: 700;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;زوجته :&nbsp;</span>
            <span style="white-space: nowrap;">
                <span style="color: #111827;">{{ $record->wife->displayFullName() }}</span>{!! $differentCountryFlag($record->wife) !!}
            </span>
        </div>
    @endif

    @if($record->wife2)
        <div style="display: block;">
            <span style="color: #00bb00; font-weight: 700;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;زوجته الثانية :&nbsp;</span>
            <span style="color: #111827;">{{ $record->wife2->displayFullName() }}</span>
        </div>
    @endif

    @if($record->hisSons->count() > 0)
        <div style="display: block; white-space: normal;">
            <span style="color: aqua; font-weight: 700;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;أبناؤه :&nbsp;</span>
            <span style="white-space: nowrap;">
                @foreach($record->hisSons as $i => $item)
                    @if($i !== 0)
                        <span>&nbsp;،&nbsp;</span>
                    @endif
                    @if($item->is_father)
                        <span style="color: #b45309; font-weight: 700;">{{ $item->displayName1() }}</span>
                    @elseif($item->is_mother)
                        <span style="color: #15803d; font-weight: 700;">{{ $item->displayName1() }}</span>
                    @else
                        <span style="color: #111827;">{{ $item->displayName1() }}</span>
                    @endif
                @endforeach
                {!! $differentCountryFlag($record->hisSons->first()) !!}
            </span>
        </div>
    @endif

    @if($record->herSons->count() > 0)
        <div style="display: block; white-space: normal;">
            <span style="color: aqua; font-weight: 700;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;أبناؤها :&nbsp;</span>
            <span style="white-space: nowrap;">
                @foreach($record->herSons as $i => $item)
                    @if($i !== 0)
                        <span>&nbsp;،&nbsp;</span>
                    @endif
                    @if($item->is_father)
                        <span style="color: #b45309; font-weight: 700;">{{ $item->displayName1() }}</span>
                    @elseif($item->is_mother)
                        <span style="color: #15803d; font-weight: 700;">{{ $item->displayName1() }}</span>
                    @else
                        <span style="color: #111827;">{{ $item->displayName1() }}</span>
                    @endif
                @endforeach
                {!! $differentCountryFlag($record->herSons->first()) !!}
            </span>

            @if(! $record->husband)
                @php $first = $record->herSons->first(); @endphp
                <span>
                    &nbsp;&nbsp;(من : &nbsp;{{ $first->displayName2() }}&nbsp;{{ $first->displayName3() }}&nbsp;{{ $first->displayName4() }})
                </span>
            @endif
        </div>
    @endif
</div>
