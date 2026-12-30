<x-filament-panels::page>
    <style>
        .places-widget-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: #134e4a;
        }

        .places-amber-table .fi-ta-header-cell,
        .places-amber-table .fi-ta-actions-header-cell {
            background-color: #fde68a !important;
        }

        .places-amber-table .fi-ta-header-ctn {
            background-color: #fffbeb !important;
        }

        .places-amber-table .fi-ta-row:nth-child(even),
        .places-amber-table .fi-striped {
            background-color: #fffbeb !important;
        }

        .places-amber-table .fi-ta-text {
            font-size: 0.92rem;
        }

        .fi-fo-radio {
            gap: 1.25rem;
        }
    </style>

    <div class="mb-4">
        {{ $this->form }}
    </div>
</x-filament-panels::page>
