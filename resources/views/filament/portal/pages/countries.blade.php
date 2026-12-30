<x-filament-panels::page>
    <style>
        .countries-grid .fi-ta-content-grid {
            gap: 0.85rem !important;
        }

        .countries-grid .fi-ta-record {
            border: 1px solid rgba(15, 118, 110, 0.12) !important;
            border-radius: 1rem !important;
            background: linear-gradient(165deg, #ffffff 0%, #f0fdfa 60%, #ecfdf5 100%) !important;
            box-shadow: 0 8px 20px rgba(15, 118, 110, 0.06);
            overflow: hidden;
            height: 100%;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .countries-grid .fi-ta-record:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(15, 118, 110, 0.12);
        }

        .countries-grid .fi-ta-cell,
        .countries-grid .fi-ta-col,
        .countries-grid .fi-ta-stack {
            padding: 0 !important;
            width: 100%;
        }

        .country-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 1rem 0.7rem 0.9rem;
            text-align: center;
            min-height: 9.5rem;
            height: 100%;
        }

        .country-card__flag {
            width: 3.75rem;
            height: 3.75rem;
            border-radius: 9999px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            border: 2px solid rgba(15, 118, 110, 0.15);
            box-shadow: inset 0 0 0 3px rgba(255, 255, 255, 0.8);
        }

        .country-card__flag img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .country-card__short {
            font-weight: 800;
            color: #0f766e;
            font-size: 1.1rem;
            letter-spacing: 0.04em;
        }

        .country-card__name {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f766e;
            line-height: 1.3;
        }

        .country-card__count {
            display: flex;
            align-items: baseline;
            gap: 0.35rem;
        }

        .country-card__number {
            font-size: 1.35rem;
            font-weight: 800;
            color: #b91c1c;
            font-variant-numeric: tabular-nums;
        }

        .country-card__label {
            font-size: 0.8rem;
            color: #64748b;
        }
    </style>

    {{ $this->table }}
</x-filament-panels::page>
