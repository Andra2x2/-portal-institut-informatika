@extends('layouts.portal')

@section('title', 'Profil')

@section('content')
    <div class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px] flex flex-col gap-12">
        <section>
            <x-page-header eyebrow="Tentang Institusi" title="Profil & Sambutan" description="Gambaran umum Institut Informatika dan sambutan institusi." />
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-4">
                    <div class="w-full aspect-[3/4] max-h-[420px] rounded-xl bg-primary text-on-primary bg-dot-grid-light flex flex-col items-center justify-center gap-4 p-6 text-center shadow-sm" role="img" aria-label="Panel monogram Portal Institut Informatika">
                        <span class="font-display text-6xl leading-none" aria-hidden="true">II</span>
                        <span class="h-px w-12 bg-white/40" aria-hidden="true"></span>
                        <span class="text-xs font-semibold uppercase tracking-[0.22em] text-primary-soft">Profil Institusi</span>
                    </div>
                </div>
                <div class="lg:col-span-8 flex flex-col gap-4">
                    <span class="text-xs font-semibold uppercase tracking-wider text-primary">Sambutan Institusi</span>
                    <h2 class="font-display text-headline-mobile lg:text-headline-lg">{{ $welcome['quote'] }}</h2>
                    <p class="text-base text-on-surface-variant max-w-prose">{{ $welcome['body'] }}</p>
                    @if (! empty($welcome['leader']) || ! empty($welcome['position']))
                        <div class="border-t border-outline-variant/60 pt-3 flex flex-col gap-0.5">
                            @if (! empty($welcome['leader']))
                                <span class="text-base font-semibold">{{ $welcome['leader'] }}</span>
                            @endif
                            @if (! empty($welcome['position']))
                                <span class="text-sm text-on-surface-variant">{{ $welcome['position'] }}</span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section class="rounded-xl bg-primary text-on-primary p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 flex flex-col gap-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-primary-soft">Arah Kelembagaan</span>
                <h2 class="font-display text-headline-mobile lg:text-headline-lg">Visi &amp; Misi</h2>
                <p class="text-base text-primary-soft max-w-prose">{{ $vision }}</p>
            </div>
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($missions as $mission)
                    <div class="rounded-lg bg-primary-container p-5 flex flex-col gap-1.5">
                        <span class="font-mono text-[13px] text-primary-soft">{{ $mission['code'] }}</span>
                        <h3 class="text-base font-semibold">{{ $mission['title'] }}</h3>
                        <p class="text-sm text-primary-soft">{{ $mission['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
