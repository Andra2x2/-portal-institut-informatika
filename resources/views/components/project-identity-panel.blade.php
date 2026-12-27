@props(['project', 'size' => 'card'])

@php
    $primaryTag = $project->tags->first();
    $categoryLabel = $primaryTag?->name ?? 'Proyek Mahasiswa';
    $haystack = strtolower(($primaryTag?->slug ?? '').' '.($primaryTag?->name ?? '').' '.$project->title);

    $variant = 'database';
    if (str_contains($haystack, 'secur') || str_contains($haystack, 'keamanan')) {
        $variant = 'security';
    } elseif (str_contains($haystack, 'internet of things') || str_contains($haystack, 'iot') || str_contains($haystack, 'networking') || str_contains($haystack, 'jaringan')) {
        $variant = 'iot';
    } elseif (str_contains($haystack, 'data') || str_contains($haystack, 'artificial') || str_contains($haystack, 'dashboard') || str_contains($haystack, 'analisis')) {
        $variant = 'data';
    } elseif (str_contains($haystack, 'mobile')) {
        $variant = 'mobile';
    } elseif (str_contains($haystack, 'ui/ux') || str_contains($haystack, 'design') || str_contains($haystack, 'tugas')) {
        $variant = 'design';
    } elseif (str_contains($haystack, 'web')) {
        $variant = 'web';
    }

    $variantClasses = [
        'web' => 'bg-primary text-on-primary',
        'security' => 'bg-inverse-surface text-inverse-on-surface',
        'iot' => 'bg-primary-container text-on-primary',
        'data' => 'bg-primary-soft text-on-primary-soft',
        'mobile' => 'bg-primary-soft text-on-primary-soft',
        'design' => 'bg-tertiary-container text-on-tertiary-container',
        'database' => 'bg-surface-container text-on-surface',
    ][$variant];

    $patternClass = in_array($variant, ['web', 'security', 'iot'], true) ? 'bg-dot-grid-light' : 'bg-dot-grid';
    $chipClass = in_array($variant, ['data', 'mobile', 'design', 'database'], true)
        ? 'bg-white/60'
        : 'bg-white/15';

    $words = preg_split('/\s+/', trim($project->title));
    $initials = strtoupper(($words[0][0] ?? 'P').($words[1][0] ?? 'M'));
    $code = 'PRJ-'.str_pad((string) ($project->id ?? 0), 2, '0', STR_PAD_LEFT);
@endphp

<div class="relative overflow-hidden {{ $variantClasses }} {{ $size === 'detail' ? 'aspect-video' : 'aspect-[16/7]' }} flex flex-col justify-between p-5"
     role="img" aria-label="Identitas proyek {{ $project->title }} kategori {{ $categoryLabel }}">
    <div class="absolute inset-0 {{ $patternClass }}" aria-hidden="true"></div>

    <div class="relative flex items-start justify-between gap-3">
        <span class="text-[11px] font-semibold uppercase tracking-[0.18em] opacity-80">{{ $categoryLabel }}</span>
        <span class="font-mono text-xs tabular-nums opacity-70">{{ $code }}</span>
    </div>

    <div class="relative flex items-end justify-between gap-3">
        <span class="inline-flex rounded-lg {{ $chipClass }} p-2.5" aria-hidden="true">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                @switch($variant)
                    @case('web')
                        <path d="m8 6-6 6 6 6M16 6l6 6-6 6M13.5 4l-3 16" />
                        @break
                    @case('iot')
                        <circle cx="12" cy="12" r="2.4" />
                        <circle cx="4.5" cy="5.5" r="1.8" />
                        <circle cx="19.5" cy="5.5" r="1.8" />
                        <circle cx="4.5" cy="18.5" r="1.8" />
                        <circle cx="19.5" cy="18.5" r="1.8" />
                        <path d="M6 7l4 3.4M18 7l-4 3.4M6 17l4-3.4M18 17l-4-3.4" />
                        @break
                    @case('data')
                        <path d="M4 4v16h16" />
                        <path d="M8 16v-5M12 16V8M16 16v-8M20 16V6" />
                        @break
                    @case('security')
                        <path d="M12 3l7 3v5c0 4.6-3 7.6-7 9-4-1.4-7-4.4-7-9V6Z" />
                        <path d="m9 12 2 2 4-4.5" />
                        @break
                    @case('mobile')
                        <rect x="7" y="2.5" width="10" height="19" rx="2.5" />
                        <path d="M11 18.5h2" />
                        @break
                    @case('design')
                        <path d="m12 3 9 5-9 5-9-5Z" />
                        <path d="m3 13 9 5 9-5" />
                        @break
                    @default
                        <ellipse cx="12" cy="5.5" rx="8" ry="3" />
                        <path d="M4 5.5v13c0 1.7 3.6 3 8 3s8-1.3 8-3v-13" />
                        <path d="M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3" />
                @endswitch
            </svg>
        </span>
        <span class="font-display text-3xl leading-none opacity-90" aria-hidden="true">{{ $initials }}</span>
    </div>
</div>
