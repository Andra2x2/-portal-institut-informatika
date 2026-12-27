@props(['item'])

@php($icon = $item['icon'] ?? 'library')

<article class="rounded-lg border border-outline-variant/55 bg-surface-lowest shadow-sm overflow-hidden flex flex-col h-full">
    <div class="p-5 flex flex-col gap-3">
        <span class="inline-flex self-start rounded-md bg-primary-soft text-primary p-2.5" aria-hidden="true">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                @switch($icon)
                    @case('laboratory')
                        <rect x="3" y="4" width="18" height="12" rx="1.5" />
                        <path d="M7 20h10M12 16v4" />
                        <path d="m9.5 8.5 2 2-2 2M12.5 12.5H15" />
                        @break
                    @case('learning')
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                        @break
                    @case('services')
                        <path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm18 0h-3a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-5Z" />
                        <path d="M3 14v-2a9 9 0 0 1 18 0v2" />
                        @break
                    @default
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
                @endswitch
            </svg>
        </span>
        <h3 class="text-lg font-semibold leading-snug">{{ $item['name'] }}</h3>
        <p class="text-sm text-on-surface-variant">{{ $item['description'] }}</p>
    </div>
</article>
