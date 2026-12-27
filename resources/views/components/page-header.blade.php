@props(['eyebrow' => '', 'title', 'description' => null])

<div class="flex flex-col gap-2 mb-8 lg:mb-10">
    @if ($eyebrow)
        <span class="text-xs font-semibold uppercase tracking-wider text-primary">{{ $eyebrow }}</span>
    @endif
    <h1 class="font-display text-display-mobile lg:text-headline-lg text-on-surface">{{ $title }}</h1>
    @if ($description)
        <p class="text-base text-on-surface-variant max-w-prose">{{ $description }}</p>
    @endif
</div>
