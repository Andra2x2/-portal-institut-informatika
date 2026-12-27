@props(['eyebrow' => '', 'title', 'description' => null, 'eyebrowTone' => 'primary'])

<div class="flex flex-col gap-2 mb-6 lg:mb-8">
    @if ($eyebrow)
        <span class="text-xs font-semibold uppercase tracking-wider {{ $eyebrowTone === 'tertiary' ? 'text-tertiary' : 'text-primary' }}">{{ $eyebrow }}</span>
    @endif
    <h2 class="font-display text-headline-mobile lg:text-headline-lg text-on-surface">{{ $title }}</h2>
    @if ($description)
        <p class="text-base text-on-surface-variant max-w-prose">{{ $description }}</p>
    @endif
</div>
