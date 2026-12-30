<x-filament-panels::page>
    <style>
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

        .table_head_amber .fi-ta-text,
        .table_head_amber .victim-full-data {
            font-family: "Amiri", "Traditional Arabic", "Simplified Arabic", "Times New Roman", serif !important;
            font-size: 0.9rem !important;
            line-height: 1.4 !important;
        }
    </style>

    <div
        x-data="{ open: false, src: null, title: '' }"
        x-on:open-image-preview.window="open = true; src = $event.detail.src; title = $event.detail.title || ''"
        x-on:keydown.escape.window="open = false"
    >
        {{ $this->table }}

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
