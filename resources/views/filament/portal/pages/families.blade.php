<x-filament-panels::page>
    <style>
        .fam-wrap {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .fam-note {
            font-size: 0.9rem;
            color: #64748b;
            margin: 0;
        }

        .fam-crumbs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.9rem;
        }

        .fam-crumb {
            border: 0;
            background: #ecfdf5;
            color: #0f766e;
            border-radius: 9999px;
            padding: 0.25rem 0.75rem;
            font-weight: 600;
            cursor: pointer;
        }

        .fam-crumb:hover {
            background: #ccfbf1;
        }

        .fam-crumb.is-muted {
            background: transparent;
            color: #94a3b8;
            cursor: default;
        }

        .fam-crumb-sep {
            color: #94a3b8;
        }

        .fam-grid {
            display: grid;
            gap: 0.85rem;
            grid-template-columns: 1fr;
        }

        @media (min-width: 1024px) {
            .fam-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        .fam-panel {
            border: 1px solid rgba(15, 118, 110, 0.12);
            border-radius: 1rem;
            background: linear-gradient(180deg, #fffbeb 0%, #ffffff 28%);
            overflow: hidden;
            min-height: 18rem;
            display: flex;
            flex-direction: column;
        }

        .fam-panel.is-dimmed {
            opacity: 0.55;
        }

        .fam-panel__head {
            padding: 0.85rem 1rem;
            background: #fde68a;
            border-bottom: 1px solid rgba(180, 83, 9, 0.15);
        }

        .fam-panel__title {
            margin: 0;
            font-size: 0.98rem;
            font-weight: 800;
            color: #78350f;
        }

        .fam-panel__sub {
            margin: 0.2rem 0 0;
            font-size: 0.78rem;
            color: #92400e;
        }

        .fam-panel__body {
            flex: 1;
            overflow: auto;
            max-height: 28rem;
        }

        .fam-row {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.7rem 1rem;
            border: 0;
            border-bottom: 1px solid rgba(15, 118, 110, 0.07);
            background: transparent;
            text-align: start;
            cursor: pointer;
        }

        .fam-row:nth-child(even) {
            background: #fffbeb;
        }

        .fam-row:hover {
            background: #ecfdf5;
        }

        .fam-row.is-active {
            background: #ccfbf1;
            box-shadow: inset 3px 0 0 #0f766e;
        }

        .fam-row__name {
            font-weight: 700;
            color: #0f766e;
            font-size: 0.92rem;
        }

        .fam-row__count {
            font-weight: 800;
            color: #b91c1c;
            font-variant-numeric: tabular-nums;
            flex-shrink: 0;
        }

        .fam-empty {
            padding: 1.5rem 1rem;
            text-align: center;
            color: #94a3b8;
            font-size: 0.88rem;
        }
    </style>

    <div class="fam-wrap">
        <p class="fam-note">
            إحصائيات الليبيين فقط · الطبقات: التركيبة ← القبيلة ← العائلة الكبرى ← العائلات · بدون تفاصيل أسماء الضحايا
        </p>

        <div class="fam-crumbs">
            <button type="button" class="fam-crumb" wire:click="resetToTarkebas">التركيبات</button>

            @if($tarkebaName)
                <span class="fam-crumb-sep">←</span>
                <button type="button" class="fam-crumb" wire:click="resetToTribes">{{ $tarkebaName }}</button>
            @else
                <span class="fam-crumb-sep">←</span>
                <span class="fam-crumb is-muted">القبيلة</span>
            @endif

            @if($tribeName)
                <span class="fam-crumb-sep">←</span>
                <button type="button" class="fam-crumb" wire:click="resetToBigFamilies">{{ $tribeName }}</button>
            @else
                <span class="fam-crumb-sep">←</span>
                <span class="fam-crumb is-muted">العائلة الكبرى</span>
            @endif

            @if($bigFamilyName)
                <span class="fam-crumb-sep">←</span>
                <span class="fam-crumb">{{ $bigFamilyName }}</span>
            @else
                <span class="fam-crumb-sep">←</span>
                <span class="fam-crumb is-muted">العائلات</span>
            @endif
        </div>

        <div class="fam-grid">
            {{-- 1. التركيبة --}}
            <section class="fam-panel">
                <div class="fam-panel__head">
                    <h3 class="fam-panel__title">التركيبة الاجتماعية</h3>
                    <p class="fam-panel__sub">اختر تركيبة لعرض قبائلها</p>
                </div>
                <div class="fam-panel__body">
                    @forelse ($tarkebas as $item)
                        <button
                            type="button"
                            class="fam-row {{ $tarkebaId === $item['id'] ? 'is-active' : '' }}"
                            wire:click="selectTarkeba({{ $item['id'] }}, @js($item['name']))"
                        >
                            <span class="fam-row__name">{{ $item['name'] }}</span>
                            <span class="fam-row__count">{{ number_format($item['victims_count']) }}</span>
                        </button>
                    @empty
                        <div class="fam-empty">لا توجد بيانات</div>
                    @endforelse
                </div>
            </section>

            {{-- 2. القبيلة --}}
            <section class="fam-panel {{ $tarkebaId ? '' : 'is-dimmed' }}">
                <div class="fam-panel__head">
                    <h3 class="fam-panel__title">القبيلة</h3>
                    <p class="fam-panel__sub">
                        @if($tarkebaName)
                            ضمن: {{ $tarkebaName }}
                        @else
                            بانتظار اختيار التركيبة
                        @endif
                    </p>
                </div>
                <div class="fam-panel__body">
                    @if(! $tarkebaId)
                        <div class="fam-empty">اختر تركيبة اجتماعية أولاً</div>
                    @else
                        @forelse ($tribes as $item)
                            <button
                                type="button"
                                class="fam-row {{ $tribeId === $item['id'] ? 'is-active' : '' }}"
                                wire:click="selectTribe({{ $item['id'] }}, @js($item['name']))"
                            >
                                <span class="fam-row__name">{{ $item['name'] }}</span>
                                <span class="fam-row__count">{{ number_format($item['victims_count']) }}</span>
                            </button>
                        @empty
                            <div class="fam-empty">لا توجد قبائل مرتبطة</div>
                        @endforelse
                    @endif
                </div>
            </section>

            {{-- 3. العائلة الكبرى --}}
            <section class="fam-panel {{ $tribeId ? '' : 'is-dimmed' }}">
                <div class="fam-panel__head">
                    <h3 class="fam-panel__title">العائلة الكبرى</h3>
                    <p class="fam-panel__sub">
                        @if($tribeName)
                            ضمن قبيلة: {{ $tribeName }}
                        @else
                            بانتظار اختيار القبيلة
                        @endif
                    </p>
                </div>
                <div class="fam-panel__body">
                    @if(! $tribeId)
                        <div class="fam-empty">اختر قبيلة أولاً</div>
                    @else
                        @forelse ($bigFamilies as $item)
                            <button
                                type="button"
                                class="fam-row {{ $bigFamilyId === $item['id'] ? 'is-active' : '' }}"
                                wire:click="selectBigFamily({{ $item['id'] }}, @js($item['name']))"
                            >
                                <span class="fam-row__name">{{ $item['name'] }}</span>
                                <span class="fam-row__count">{{ number_format($item['victims_count']) }}</span>
                            </button>
                        @empty
                            <div class="fam-empty">لا توجد عائلات كبرى</div>
                        @endforelse
                    @endif
                </div>
            </section>

            {{-- 4. العائلات --}}
            <section class="fam-panel {{ $bigFamilyId ? '' : 'is-dimmed' }}">
                <div class="fam-panel__head">
                    <h3 class="fam-panel__title">العائلات</h3>
                    <p class="fam-panel__sub">
                        @if($bigFamilyName)
                            ضمن: {{ $bigFamilyName }}
                        @else
                            بانتظار اختيار العائلة الكبرى
                        @endif
                    </p>
                </div>
                <div class="fam-panel__body">
                    @if(! $bigFamilyId)
                        <div class="fam-empty">اختر عائلة كبرى أولاً</div>
                    @else
                        @forelse ($familyShows as $item)
                            <div class="fam-row is-active" style="cursor: default;">
                                <span class="fam-row__name">{{ $item['name'] }}</span>
                                <span class="fam-row__count">{{ number_format($item['victims_count']) }}</span>
                            </div>
                        @empty
                            <div class="fam-empty">لا توجد عائلات</div>
                        @endforelse
                    @endif
                </div>
            </section>
        </div>
    </div>
</x-filament-panels::page>
