@props(['item'])

<article class="rounded-lg border border-outline-variant/55 bg-surface-lowest shadow-sm overflow-hidden flex flex-col h-full"
         x-data="{ expanded: false }">
    <div class="p-5 flex flex-col justify-between gap-3 flex-1">
        <div class="flex flex-col gap-1.5">
            @if (! empty($item['date']))
                <span class="text-xs font-medium text-primary">{{ $item['date'] }}</span>
            @endif
            <h3 class="text-base font-semibold leading-snug line-clamp-2">{{ $item['title'] }}</h3>
            <p class="text-sm text-on-surface-variant"
               :class="expanded ? 'line-clamp-none' : 'line-clamp-3'">{{ $item['summary'] }}</p>
        </div>
        <div class="flex items-center justify-between gap-2">
            @if (! empty($item['category']))
                <span class="rounded-full bg-primary-soft text-on-primary-soft px-2.5 py-0.5 text-xs font-medium">{{ $item['category'] }}</span>
            @endif
            <button type="button" @click="expanded = !expanded" :aria-expanded="expanded"
                    class="ml-auto min-h-9 inline-flex items-center px-2 text-sm font-semibold text-primary hover:underline">
                <span x-text="expanded ? 'Tutup' : 'Baca selengkapnya'"></span>
            </button>
        </div>
    </div>
</article>
