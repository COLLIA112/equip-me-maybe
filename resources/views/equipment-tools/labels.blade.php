<x-app-layout>
    <x-slot name="header"><h1 class="page-title">Print equipment QR labels</h1></x-slot>
    <div x-data="{ all: @js($equipment->pluck('qr_code')->all()), selected: [] }">
        <div class="mb-5 flex flex-wrap items-center gap-4 print:hidden">
            @if ($equipment->isNotEmpty())
                <x-primary-button type="button" disabled x-bind:disabled="selected.length === 0" x-on:click="window.print()" class="disabled:cursor-not-allowed disabled:opacity-50">Print selected labels</x-primary-button>
                <button type="button" x-on:click="selected = [...all]" class="text-sm font-semibold text-blue-700 underline">Select all</button>
                <button type="button" x-on:click="selected = []" class="text-sm font-semibold text-blue-700 underline">Clear selection</button>
                <p role="status" class="text-sm" x-text="`${selected.length} of ${all.length} labels selected`"></p>
            @endif
            <a href="{{ route('equipment.tools.index') }}" class="text-sm font-semibold text-blue-700 underline">Back to equipment tools</a>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 print:grid-cols-3">
            @forelse ($equipment as $item)
                <article class="break-inside-avoid rounded-lg border border-slate-300 bg-white p-4 text-slate-950 print:break-inside-avoid" aria-label="Label for {{ $item->name }}"
                    x-bind:class="{ 'print:hidden': !selected.includes(@js($item->qr_code)) }">
                    <label class="mb-3 flex cursor-pointer items-center gap-2 text-sm font-medium print:hidden">
                        <input type="checkbox" value="{{ $item->qr_code }}" x-model="selected"
                            aria-label="Select label for {{ $item->name }}, serial {{ $item->serial_number }}"
                            class="rounded border-slate-400 text-blue-700">
                        Select label
                    </label>
                    <h2 class="break-words font-semibold">{{ $item->name }}</h2>
                    <p class="break-words text-sm">Serial {{ $item->serial_number }}</p>
                    <p class="text-sm">{{ $item->lab->name }}</p>
                    <x-equipment-qr :code="$item->qr_code" :size="144" />
                </article>
            @empty
                <x-empty-state>No equipment labels to print in your managed laboratories.</x-empty-state>
            @endforelse
        </div>
    </div>
</x-app-layout>
