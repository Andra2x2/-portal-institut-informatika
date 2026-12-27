@props(['item', 'highlight' => false])

<article class="rounded-lg border border-outline-variant/55 bg-surface-lowest shadow-sm p-5 flex flex-col gap-2 h-full">
    @php($kicker = $item['label'] ?? $item['deadline'] ?? null)
    @if ($kicker)
        <span class="text-xs font-medium {{ $highlight ? 'text-tertiary' : 'text-primary' }}">{{ $kicker }}</span>
    @endif
    <h3 class="text-base font-semibold leading-snug line-clamp-2">{{ $item['title'] }}</h3>
    <p class="text-sm text-on-surface-variant line-clamp-3">{{ $item['summary'] }}</p>
</article>
