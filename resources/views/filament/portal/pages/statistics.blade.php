<x-filament-panels::page>
    <style>
        .stats-rank-card {
            border-radius: 1rem;
            border: 1px solid rgba(15, 118, 110, 0.12);
            background: linear-gradient(165deg, #ffffff 0%, #f0fdfa 55%, #ecfdf5 100%);
            overflow: hidden;
        }

        .stats-rank-card h3 {
            margin: 0;
            padding: 0.9rem 1.1rem;
            font-size: 1rem;
            font-weight: 700;
            color: #0f766e;
            border-bottom: 1px solid rgba(15, 118, 110, 0.1);
            background: rgba(255, 255, 255, 0.7);
        }

        .stats-rank-list {
            list-style: none;
            margin: 0;
            padding: 0.4rem 0;
        }

        .stats-rank-list li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.55rem 1.1rem;
            border-bottom: 1px solid rgba(15, 118, 110, 0.06);
        }

        .stats-rank-list li:last-child {
            border-bottom: 0;
        }

        .stats-rank-index {
            width: 1.7rem;
            height: 1.7rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: #0f766e;
            background: #ccfbf1;
            flex-shrink: 0;
        }

        .stats-rank-list li:nth-child(-n+3) .stats-rank-index {
            background: #0f766e;
            color: #fff;
        }

        .stats-rank-meta {
            flex: 1;
            min-width: 0;
        }

        .stats-rank-name {
            font-weight: 600;
            color: #134e4a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .stats-rank-sub {
            font-size: 0.78rem;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .stats-rank-count {
            font-weight: 800;
            color: #b91c1c;
            font-variant-numeric: tabular-nums;
            flex-shrink: 0;
        }

        .stats-note {
            margin-top: 1rem;
            font-size: 0.85rem;
            color: #64748b;
            text-align: center;
        }
    </style>

    <div class="grid gap-4 md:grid-cols-2">
        <section class="stats-rank-card">
            <h3>أكثر العائلات تضرراً</h3>
            <ul class="stats-rank-list">
                @forelse ($this->topFamilies as $i => $family)
                    <li>
                        <span class="stats-rank-index">{{ $i + 1 }}</span>
                        <div class="stats-rank-meta">
                            <div class="stats-rank-name">{{ $family->name }}</div>
                            <div class="stats-rank-sub">{{ $family->country?->name ?? '—' }}</div>
                        </div>
                        <span class="stats-rank-count">{{ number_format($family->victims_count) }}</span>
                    </li>
                @empty
                    <li><span class="stats-rank-sub">لا توجد بيانات</span></li>
                @endforelse
            </ul>
        </section>

        <section class="stats-rank-card">
            <h3>أكثر الشوارع تضرراً</h3>
            <ul class="stats-rank-list">
                @forelse ($this->topStreets as $i => $street)
                    <li>
                        <span class="stats-rank-index">{{ $i + 1 }}</span>
                        <div class="stats-rank-meta">
                            <div class="stats-rank-name">{{ $street->name }}</div>
                            <div class="stats-rank-sub">
                                {{ $street->area?->name ?? '—' }}
                                @if($street->road?->east_west)
                                    · {{ $street->road->east_west->label() }}
                                @endif
                            </div>
                        </div>
                        <span class="stats-rank-count">{{ number_format($street->victims_count) }}</span>
                    </li>
                @empty
                    <li><span class="stats-rank-sub">لا توجد بيانات</span></li>
                @endforelse
            </ul>
        </section>
    </div>

    <p class="stats-note">
        الأرقام مُحدَّثة من قاعدة البيانات · الفئات العمرية منسوبة لسنة الفيضان 2023
    </p>
</x-filament-panels::page>
