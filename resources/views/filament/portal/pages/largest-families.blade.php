@php
    use App\Support\Media;
@endphp

<x-filament-panels::page>
    <style>
        .lf-wrap {
            display: grid;
            gap: 1rem;
            grid-template-columns: 1fr;
        }

        @media (min-width: 1024px) {
            .lf-wrap {
                grid-template-columns: minmax(280px, 0.9fr) minmax(0, 1.4fr);
            }
        }

        .lf-note {
            grid-column: 1 / -1;
            margin: 0;
            color: #64748b;
            font-size: 0.9rem;
        }

        .lf-panel {
            border: 1px solid rgba(15, 118, 110, 0.12);
            border-radius: 1rem;
            background: #fff;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 22rem;
        }

        .lf-panel__head {
            padding: 0.9rem 1rem;
            background: #fde68a;
            border-bottom: 1px solid rgba(180, 83, 9, 0.15);
        }

        .lf-panel__title {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 800;
            color: #9a3412;
        }

        .lf-panel__sub {
            margin: 0.25rem 0 0;
            font-size: 0.8rem;
            color: #92400e;
        }

        .lf-search {
            margin: 0.75rem 1rem 0.25rem;
        }

        .lf-search input {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 0.65rem;
            padding: 0.55rem 0.8rem;
            font-size: 0.9rem;
        }

        .lf-body {
            flex: 1;
            overflow: auto;
            max-height: 70vh;
        }

        .lf-root {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 0.5rem 0.75rem;
            align-items: center;
            padding: 0.85rem 1rem;
            border: 0;
            border-bottom: 1px solid #f1f5f9;
            background: transparent;
            text-align: start;
            cursor: pointer;
        }

        .lf-root:nth-child(even) { background: #fffbeb; }
        .lf-root:hover { background: #ecfdf5; }
        .lf-root.is-active {
            background: #ccfbf1;
            box-shadow: inset 3px 0 0 #0f766e;
        }

        .lf-root__main {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            min-width: 0;
        }

        .lf-avatar {
            width: 52px;
            height: 52px;
            border-radius: 9999px;
            object-fit: cover;
            flex-shrink: 0;
            background: #e2e8f0;
        }

        .lf-root__name {
            font-weight: 800;
            color: #1d4ed8;
            font-size: 0.95rem;
        }

        .lf-root__spouse {
            font-size: 0.8rem;
            color: #15803d;
            margin-top: 0.15rem;
        }

        .lf-root__count {
            font-weight: 800;
            color: #b91c1c;
            font-size: 1.05rem;
        }

        .lf-desc-item {
            display: grid;
            grid-template-columns: 72px 1fr;
            gap: 0.75rem;
            padding: 0.9rem 1rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .lf-desc-item:nth-child(even) { background: #fffbeb; }

        .lf-desc-avatar {
            width: 68px;
            height: 68px;
            border-radius: 9999px;
            object-fit: cover;
            background: #e2e8f0;
            cursor: pointer;
        }

        .lf-empty {
            padding: 2rem 1rem;
            text-align: center;
            color: #94a3b8;
        }
    </style>

    <div
        class="lf-wrap"
        x-data="{ open: false, src: null, title: '' }"
        x-on:open-image-preview.window="open = true; src = $event.detail.src; title = $event.detail.title || ''"
        x-on:keydown.escape.window="open = false"
    >
        <p class="lf-note">
            أكبر 5 شجيرات عائلية متواصلة تبدأ من جد أو جدة (أبناء ثم أحفاد) · اضغط على الاسم لعرض التفاصيل
        </p>

        <section class="lf-panel">
            <div class="lf-panel__head">
                <h3 class="lf-panel__title">أكبر الأسر</h3>
                <p class="lf-panel__sub">اضغط على الاسم من القائمة لعرض الأبناء والأحفاد</p>
            </div>
            <div class="lf-search">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="بحث..." />
            </div>
            <div class="lf-body">
                @forelse ($this->filteredRoots as $root)
                    @php $thumb = Media::url($root['image'] ?? null); @endphp
                    <button
                        type="button"
                        class="lf-root {{ $selectedId === $root['id'] ? 'is-active' : '' }}"
                        wire:click="selectRoot({{ $root['id'] }}, @js($root['name']))"
                    >
                        <div class="lf-root__main">
                            @if($thumb)
                                <img class="lf-avatar" src="{{ $thumb }}" alt="" />
                            @else
                                <div class="lf-avatar"></div>
                            @endif
                            <div>
                                <div class="lf-root__name">{{ $root['name'] }}</div>
                                @if(!empty($root['spouse']))
                                    <div class="lf-root__spouse">{{ $root['spouse'] }}</div>
                                @endif
                            </div>
                        </div>
                        <span class="lf-root__count">{{ number_format($root['tree_size']) }}</span>
                    </button>
                @empty
                    <div class="lf-empty">لا توجد أسر ضمن القائمة</div>
                @endforelse
            </div>
        </section>

        <section class="lf-panel">
            <div class="lf-panel__head">
                <h3 class="lf-panel__title">الأبناء والأحفاد</h3>
                <p class="lf-panel__sub">
                    @if($selectedName)
                        شجرة: {{ $selectedName }}
                    @else
                        اختر أسرة من القائمة
                    @endif
                </p>
            </div>
            @if($selectedId)
                <div class="lf-search">
                    <input type="search" wire:model.live.debounce.300ms="detailSearch" placeholder="بحث في الأبناء..." />
                </div>
            @endif
            <div class="lf-body">
                @if(! $selectedId)
                    <div class="lf-empty">اختر جداً أو جدة من القائمة اليمنى</div>
                @else
                    @forelse ($this->descendants as $record)
                        @php
                            $imgs = collect($record->images ?? [])
                                ->when(filled($record->image), fn ($c) => $c->prepend($record->image))
                                ->filter()
                                ->values();
                            $avatar = Media::url($imgs->first());
                        @endphp
                        <div class="lf-desc-item">
                            @if($avatar)
                                <img
                                    class="lf-desc-avatar"
                                    src="{{ $avatar }}"
                                    alt=""
                                    x-on:click="$dispatch('open-image-preview', { src: @js($avatar), title: @js($record->displayFullName()) })"
                                />
                            @else
                                <div class="lf-desc-avatar"></div>
                            @endif
                            <div>
                                @include('filament.portal.pages.assist.full-data', ['record' => $record])
                            </div>
                        </div>
                    @empty
                        <div class="lf-empty">لا يوجد أبناء مسجّلون لهذه الشجرة</div>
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
