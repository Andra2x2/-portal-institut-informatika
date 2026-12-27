@props(['label' => 'Ilustrasi akademik', 'aspect' => 'aspect-video'])

<div {{ $attributes->merge(['class' => "w-full $aspect rounded-lg border border-outline-variant bg-gradient-to-br from-surface-container to-surface-low flex flex-col items-center justify-center gap-1.5 p-4 text-center text-on-surface-variant"]) }}
     role="img" aria-label="{{ $label }}">
    <span class="font-display text-2xl text-primary" aria-hidden="true">II</span>
    <span class="font-mono text-[13px] text-primary">{{ $label }}</span>
</div>
