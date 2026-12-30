@php
    use App\Support\Media;
@endphp

<x-filament-panels::page>
    <style>
        .gg-wrap {
            display: grid;
            gap: 0.85rem;
            grid-template-columns: 1fr;
        }

        @media (min-width: 1100px) {
            .gg-wrap {
                grid-template-columns: minmax(240px, 0.85fr) minmax(0, 1.1fr) minmax(0, 1.1fr);
            }
        }

        .gg-note {
            grid-column: 1 / -1;
            margin: 0;
            color: #64748b;
            font-size: 0.9rem;
        }

        .gg-panel {
            border: 1px solid rgba(15, 118, 110, 0.12);
            border-radius: 1rem;
            background: #fff;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 20rem;
        }

        .gg-panel__head {
            padding: 0.85rem 1rem;
            background: #fde68a;
            border-bottom: 1px solid rgba(180, 83, 9, 0.15);
        }

        .gg-panel__title {
            margin: 0;
            font-size: 1rem;
            font-weight: 800;
            color: #9a3412;
        }

        .gg-panel__sub {
            margin: 0.2rem 0 0;
            font-size: 0.78rem;
            color: #92400e;
        }

        .gg-search {
            margin: 0.65rem 0.85rem 0.2rem;
        }

        .gg-search input {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 0.65rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.88rem;
        }

        .gg-body {
            flex: 1;
            overflow: auto;
            max-height: 68vh;
        }

        .gg-root {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 0.5rem;
            align-items: center;
            padding: 0.8rem 0.9rem;
            border: 0;
            border-bottom: 1px solid #f1f5f9;
            background: transparent;
            text-align: start;
            cursor: pointer;
        }

        .gg-root:nth-child(even) { background: #fffbeb; }
        .gg-root:hover { background: #ecfdf5; }
        .gg-root.is-active {
            background: #ccfbf1;
            box-shadow: inset 3px 0 0 #0f766e;
        }

        .gg-root__main {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            min-width: 0;
        }

        .gg-avatar {
            width: 48px;
            height: 48px;
            border-radius: 9999px;
            object-fit: cover;
            background: #e2e8f0;
            flex-shrink: 0;
        }

        .gg-root__name {
            font-weight: 800;
            color: #1d4ed8;
            font-size: 0.9rem;
        }

        .gg-birth {
            font-size: 0.8rem;
            font-weight: 700;
            color: #be123c;
            margin-top: 0.15rem;
        }

        .gg-root__count {
            font-weight: 800;
            color: #b91c1c;
            font-size: 1rem;
        }

        .gg-person {
            display: grid;
            grid-template-columns: 64px 1fr;
            gap: 0.65rem;
            padding: 0.8rem 0.9rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .gg-person:nth-child(even) { background: #fffbeb; }

        .gg-person img {
            width: 60px;
            height: 60px;
            border-radius: 9999px;
            object-fit: cover;
            background: #e2e8f0;
            cursor: pointer;
        }

        .gg-empty {
            padding: 1.75rem 1rem;
            text-align: center;
            color: #94a3b8;
            font-size: 0.88rem;
        }
    </style>

    <div
        class="gg-wrap"
        x-data="{ open: false, src: null, title: '' }"
        x-on:open-image-preview.window="open = true; src = $event.detail.src; title = $event.detail.title || ''"
        x-on:keydown.escape.window="open = false"
    >
        <p class="gg-note">
            كل من تصل قرابتهم للمستوى الرابع · اختر جداً/جدة لعرض الأبناء ثم الأحفاد الآباء
        </p>

        {{-- 1. الأجداد --}}
        <section class="gg-panel">
            <div class="gg-panel__head">
                <h3 class="gg-panel__title">أجداد الأب والأم</h3>
                <p class="gg-panel__sub">العدد المعروض: {{ count($roots) }} · اضغط على الاسم لعرض السلالة</p>
            </div>
            <div class="gg-search">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="بحث..." />
            </div>
            <div class="gg-body">
                @forelse ($this->filteredRoots as $root)
                    @php $thumb = Media::url($root['image'] ?? null); @endphp
                    <button
                        type="button"
                        class="gg-root {{ $selectedId === $root['id'] ? 'is-active' : '' }}"
                        wire:click="selectRoot({{ $root['id'] }}, @js($root['name']))"
                    >
                        <div class="gg-root__main">
                            @if($thumb)
                                <img class="gg-avatar" src="{{ $thumb }}" alt="" />
                            @else
                                <div class="gg-avatar"></div>
                            @endif
                            <div>
                                <div class="gg-root__name">{{ $root['name'] }}</div>
                                @if(!empty($root['birth_year']))
                                    <div class="gg-birth">{{ $root['birth_year'] }}</div>
                                @endif
                            </div>
                        </div>
                        <span class="gg-root__count">{{ number_format($root['tree_size']) }}</span>
                    </button>
                @empty
                    <div class="gg-empty">لا توجد حالات</div>
                @endforelse
            </div>
        </section>

        {{-- 2. الأبناء --}}
        <section class="gg-panel">
            <div class="gg-panel__head">
                <h3 class="gg-panel__title">الأبناء</h3>
                <p class="gg-panel__sub">
                    @if($selectedName) مرتبطون بـ: {{ $selectedName }} @else اختر من القائمة @endif
                </p>
            </div>
            @if($selectedId)
                <div class="gg-search">
                    <input type="search" wire:model.live.debounce.300ms="childrenSearch" placeholder="بحث..." />
                </div>
            @endif
            <div class="gg-body">
                @if(! $selectedId)
                    <div class="gg-empty">اختر جداً أو جدة أولاً</div>
                @else
                    @forelse ($this->children as $record)
                        @php
                            $imgs = collect($record->images ?? [])->when(filled($record->image), fn ($c) => $c->prepend($record->image))->filter()->values();
                            $avatar = Media::url($imgs->first());
                        @endphp
                        <div class="gg-person">
                            @if($avatar)
                                <img
                                    src="{{ $avatar }}"
                                    alt=""
                                    x-on:click="$dispatch('open-image-preview', { src: @js($avatar), title: @js($record->displayFullName()) })"
                                />
                            @else
                                <div class="gg-avatar"></div>
                            @endif
                            <div>
                                @if(filled($record->birth_year))
                                    <div class="gg-birth" style="margin-bottom: 0.25rem;">{{ $record->birth_year }}</div>
                                @endif
                                @include('filament.portal.pages.assist.full-data', ['record' => $record])
                            </div>
                        </div>
                    @empty
                        <div class="gg-empty">لا يوجد أبناء مرتبطون</div>
                    @endforelse
                @endif
            </div>
        </section>

        {{-- 3. أحفاد آباء --}}
        <section class="gg-panel">
            <div class="gg-panel__head">
                <h3 class="gg-panel__title">الأحفاد (آباء/أمهات)</h3>
                <p class="gg-panel__sub">المستوى التالي في الشجرة المتواصلة</p>
            </div>
            @if($selectedId)
                <div class="gg-search">
                    <input type="search" wire:model.live.debounce.300ms="grandSonsSearch" placeholder="بحث..." />
                </div>
            @endif
            <div class="gg-body">
                @if(! $selectedId)
                    <div class="gg-empty">اختر جداً أو جدة أولاً</div>
                @else
                    @forelse ($this->grandSons as $record)
                        @php
                            $imgs = collect($record->images ?? [])->when(filled($record->image), fn ($c) => $c->prepend($record->image))->filter()->values();
                            $avatar = Media::url($imgs->first());
                        @endphp
                        <div class="gg-person">
                            @if($avatar)
                                <img
                                    src="{{ $avatar }}"
                                    alt=""
                                    x-on:click="$dispatch('open-image-preview', { src: @js($avatar), title: @js($record->displayFullName()) })"
                                />
                            @else
                                <div class="gg-avatar"></div>
                            @endif
                            <div>
                                @if(filled($record->birth_year))
                                    <div class="gg-birth" style="margin-bottom: 0.25rem;">{{ $record->birth_year }}</div>
                                @endif
                                @include('filament.portal.pages.assist.full-data', ['record' => $record])
                            </div>
                        </div>
                    @empty
                        <div class="gg-empty">لا يوجد أحفاد آباء في هذه الشجرة</div>
                    @endforelse
                @endif
            </div>
        </section>

        <template x-teleport="body">
            <div
                x-show="open"
                x-cloak
                class="fixed inset-0 z-[100] flex items-center justify-center p-4"
                style="display: none;"
            >
                <div class="absolute inset-0 bg-black/70" x-on:click="open = false"></div>
                <div class="relative z-10 flex max-h-[90vh] max-w-[min(92vw,720px)] flex-col items-center gap-3" x-on:click.stop>
                    <p class="text-center text-base font-semibold text-white" x-text="title" x-show="title"></p>
                    <img x-bind:src="src" x-bind:alt="title" class="max-h-[80vh] max-w-full rounded-xl object-contain shadow-2xl" />
                    <button type="button" class="rounded-lg bg-white/90 px-4 py-2 text-sm font-medium text-gray-900" x-on:click="open = false">إغلاق</button>
                </div>
            </div>
        </template>
    </div>
</x-filament-panels::page>
