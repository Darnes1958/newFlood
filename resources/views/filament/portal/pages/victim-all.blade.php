<x-filament-panels::page>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">

    <style>
        .table_head_amber,
        .table_head_amber .fi-ta-text,
        .table_head_amber .fi-ta-header-cell-label,
        .table_head_amber .victim-full-data,
        .table_head_amber .victim-full-data label,
        .table_head_amber .fi-ta-actions {
            font-family: "Amiri", "Traditional Arabic", "Simplified Arabic", "Times New Roman", serif !important;
        }

        .table_head_amber .fi-ta-header-cell,
        .table_head_amber .fi-ta-actions-header-cell {
            background-color: #fde68a !important;
        }

        .table_head_amber .fi-ta-header-ctn {
            background-color: #fffbeb !important;
        }

        .table_head_amber .fi-ta-row:nth-child(even),
        .table_head_amber .fi-striped {
            background-color: #fffbeb !important;
        }

        .table_head_amber .fi-ta-cell {
            padding-top: 0.55rem !important;
            padding-bottom: 0.55rem !important;
            vertical-align: middle !important;
        }

        .table_head_amber .fi-ta-header-cell-label {
            font-size: 0.95rem !important;
            font-weight: 700 !important;
        }

        .table_head_amber .fi-ta-text,
        .table_head_amber .victim-full-data {
            font-size: 0.9rem !important;
            line-height: 1.4 !important;
        }

        .table_head_amber .fi-ta-actions {
            white-space: nowrap;
            font-size: 0.85rem !important;
        }

        .victim-full-data label {
            display: inline;
            margin: 0;
            padding: 0;
            font-size: inherit;
        }

        .table_head_amber table {
            table-layout: fixed;
            width: 100%;
        }

        .table_head_amber .col-victim-name {
            width: 38% !important;
            min-width: 22rem !important;
        }

        .table_head_amber .col-narrow {
            width: 6% !important;
            max-width: 6.5rem !important;
            white-space: nowrap;
        }

        .table_head_amber .col-medium {
            width: 10% !important;
            max-width: 9rem !important;
        }

        .table_head_amber .col-address {
            width: 9% !important;
            max-width: 8.5rem !important;
        }

        .table_head_amber .col-job,
        .table_head_amber .col-talents {
            width: 7% !important;
            max-width: 6.5rem !important;
        }

        .table_head_amber .col-address .fi-ta-text,
        .table_head_amber .col-medium .fi-ta-text {
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .table_head_amber .fi-ta-actions-cell,
        .table_head_amber .fi-ta-actions-header-cell {
            width: 5rem !important;
            max-width: 5.5rem !important;
        }
    </style>

    <div
        x-data="{ open: false, src: null, title: '' }"
        x-on:open-image-preview.window="open = true; src = $event.detail.src; title = $event.detail.title || ''"
        x-on:keydown.escape.window="open = false"
    >
        {{ $this->form }}
        {{ $this->table }}

        <template x-teleport="body">
            <div
                x-show="open"
                x-cloak
                class="fixed inset-0 z-[100] flex items-center justify-center p-4"
                style="display: none;"
            >
                <div
                    class="absolute inset-0 bg-black/70"
                    x-on:click="open = false"
                ></div>

                <div
                    class="relative z-10 flex max-h-[90vh] max-w-[min(92vw,720px)] flex-col items-center gap-3"
                    x-on:click.stop
                >
                    <p
                        class="text-center text-base font-semibold text-white"
                        x-text="title"
                        x-show="title"
                    ></p>
                    <img
                        x-bind:src="src"
                        x-bind:alt="title"
                        class="max-h-[80vh] max-w-full rounded-xl object-contain shadow-2xl"
                        style="background: #111;"
                    />
                    <button
                        type="button"
                        class="rounded-lg bg-white/90 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-white"
                        x-on:click="open = false"
                    >
                        إغلاق
                    </button>
                </div>
            </div>
        </template>
    </div>
</x-filament-panels::page>
