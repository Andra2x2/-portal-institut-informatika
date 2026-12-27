@props(['item'])

<article class="rounded-lg border border-outline-variant/55 bg-surface-lowest shadow-sm overflow-hidden flex flex-col justify-between gap-3 h-full">
    <div class="p-5 flex flex-col justify-between gap-3 flex-1">
        <span class="h-px w-10 bg-primary/60" aria-hidden="true"></span>
        <div class="flex flex-col gap-2">
            @if (! empty($item['code']))
                <span class="font-mono text-[13px] text-primary">{{ $item['code'] }}</span>
            @endif
            <h3 class="text-lg font-semibold leading-snug">{{ $item['name'] }}</h3>
            <p class="text-sm text-on-surface-variant">{{ $item['description'] }}</p>
        </div>
        <span class="text-xs text-on-surface-variant">Bagian dari spektrum bidang keilmuan informatika</span>
    </div>
</article>
