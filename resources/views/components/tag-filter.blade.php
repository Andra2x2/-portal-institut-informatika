@props(['tags', 'tagSlug' => null, 'count' => null, 'total' => null])

<div class="rounded-xl border border-outline-variant/60 bg-surface-low p-4 lg:p-5 flex flex-col gap-3">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <svg class="w-6 h-6 text-primary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
            <span class="text-base font-semibold">Filter Berdasarkan Tag</span>
        </div>
        @if ($count !== null && $total !== null)
            <span class="rounded-full bg-surface-lowest border border-outline-variant/50 px-3 py-1 text-xs font-medium text-on-surface-variant tabular-nums" aria-live="polite">
                Menampilkan {{ $count }} dari {{ $total }} proyek
            </span>
        @endif
    </div>

    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter proyek berdasarkan tag">
        <a href="{{ route('projects.index') }}"
           @if (! $tagSlug) aria-current="page" @endif
           class="inline-flex items-center min-h-10 rounded-full px-3.5 py-2 text-xs font-medium border transition-colors duration-100 @if (! $tagSlug) bg-primary text-on-primary border-primary @else bg-surface-lowest text-on-surface border-outline-variant hover:border-primary hover:text-primary @endif">
            Semua Proyek
        </a>
        @foreach ($tags as $tag)
            <a href="{{ route('projects.index', ['tag' => $tag->slug]) }}"
               @if ($tagSlug === $tag->slug) aria-current="page" @endif
               class="inline-flex items-center min-h-10 rounded-full px-3.5 py-2 text-xs font-medium border transition-colors duration-100 @if ($tagSlug === $tag->slug) bg-primary text-on-primary border-primary @else bg-surface-lowest text-on-surface border-outline-variant hover:border-primary hover:text-primary @endif">
                {{ $tag->name }}
            </a>
        @endforeach
    </div>
</div>
