@extends('layouts.portal')

@section('content')
    {{-- 1. Hero --}}
    <section class="bg-surface-lowest border-b border-outline-variant/50">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px] grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-6 flex flex-col gap-5">
                <span class="self-start inline-flex items-center rounded-full bg-primary-soft text-on-primary-soft border border-primary/20 px-3 py-1 text-xs font-semibold tracking-wider">
                    INFORMASI INSTITUSI
                </span>
                <h1 class="font-display text-display-mobile lg:text-display-lg text-on-surface">
                    Portal Informasi Institut dan Portofolio Karya Mahasiswa
                </h1>
                <p class="text-base text-on-surface-variant max-w-prose">
                    Temukan informasi akademik, program studi, fasilitas kampus, serta berbagai karya inovatif mahasiswa dalam satu portal informasi.
                </p>
                <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5 pt-1">
                    <a href="{{ route('study-programs') }}" class="inline-flex items-center justify-center min-h-11 rounded bg-primary text-on-primary px-5 py-2.5 text-sm font-semibold hover:bg-primary-container transition-colors duration-100">
                        Jelajahi Program Studi
                    </a>
                    <a href="{{ route('projects.index') }}" class="inline-flex items-center justify-center min-h-11 rounded bg-surface-lowest text-primary border border-outline-variant px-5 py-2.5 text-sm font-semibold hover:bg-surface-low transition-colors duration-100">
                        Lihat Portofolio
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6">
                <div class="rounded-xl border border-outline-variant bg-surface-lowest bg-dot-grid p-6 lg:p-8 flex flex-col gap-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <span class="w-14 h-14 rounded-lg bg-primary text-on-primary grid place-items-center shrink-0 font-display text-2xl" aria-hidden="true">II</span>
                        <div class="flex flex-col min-w-0">
                            <span class="font-display text-xl leading-tight">Portal Institut Informatika</span>
                            <span class="text-sm text-on-surface-variant">Informasi institusi dan akademik</span>
                        </div>
                    </div>

                    <div class="h-px bg-outline-variant" aria-hidden="true"></div>

                    <nav aria-label="Jelajahi portal" class="flex flex-col">
                        @foreach ([
                            ['num' => '01', 'label' => 'Profil', 'route' => 'profile'],
                            ['num' => '02', 'label' => 'Program Studi', 'route' => 'study-programs'],
                            ['num' => '03', 'label' => 'Fasilitas Kampus', 'route' => 'facilities'],
                            ['num' => '04', 'label' => 'Portofolio Mahasiswa', 'route' => 'projects.index'],
                        ] as $topic)
                            <a href="{{ route($topic['route']) }}"
                               class="group flex items-center gap-3 py-2.5 border-b border-outline-variant/60 last:border-b-0">
                                <span class="font-mono text-xs text-primary tabular-nums">{{ $topic['num'] }}</span>
                                <span class="font-medium group-hover:text-primary">{{ $topic['label'] }}</span>
                                <span class="ml-auto text-primary" aria-hidden="true">&rarr;</span>
                            </a>
                        @endforeach
                    </nav>

                    <p class="text-sm text-on-surface-variant">Temukan informasi akademik dan karya mahasiswa melalui navigasi di atas.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Sambutan --}}
    <section class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-4">
                <div class="w-full aspect-[3/4] max-h-[420px] rounded-xl bg-primary text-on-primary bg-dot-grid-light flex flex-col items-center justify-center gap-4 p-6 text-center shadow-sm" role="img" aria-label="Panel monogram Portal Institut Informatika">
                    <span class="font-display text-4xl leading-none text-primary-soft" aria-hidden="true">&ldquo;</span>
                    <span class="font-display text-6xl leading-none" aria-hidden="true">II</span>
                    <span class="h-px w-12 bg-white/40" aria-hidden="true"></span>
                    <span class="text-xs font-semibold uppercase tracking-[0.22em] text-primary-soft">Sambutan Institusi</span>
                </div>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-primary">Sambutan Institusi</span>
                <h2 class="font-display text-headline-mobile lg:text-headline-lg text-on-surface">{{ $welcome['quote'] }}</h2>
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

    {{-- 3. Berita & 4. Pengumuman --}}
    <section class="bg-surface-low border-y border-outline-variant/50">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px] grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8">
                <div class="flex items-end justify-between gap-3 mb-5">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-primary">Kabar Kampus</span>
                        <h2 class="font-display text-headline-mobile lg:text-headline-lg">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('news') }}" class="text-sm font-semibold text-primary hover:underline shrink-0">Semua Berita</a>
                </div>
                @if (empty($news))
                    <div class="rounded-lg border border-dashed border-outline-variant bg-surface-lowest p-8 text-center">
                        <h3 class="text-lg font-semibold">Belum ada berita yang diterbitkan</h3>
                        <p class="text-sm text-on-surface-variant mt-1">Berita terbaru seputar kegiatan akademik dan institusi akan ditampilkan di bagian ini.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach (array_slice($news, 0, 3) as $item)
                            <x-news-card :item="$item" />
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-4">
                <x-section-heading eyebrow="Informasi" eyebrowTone="tertiary" title="Pengumuman" />
                @forelse ($announcements as $index => $item)
                    <div class="mb-3">
                        <x-announcement-card :item="$item" :highlight="$index === 0" />
                    </div>
                @empty
                    <div class="rounded-lg border border-dashed border-outline-variant bg-surface-lowest p-6 text-center">
                        <h3 class="text-base font-semibold">Belum ada pengumuman</h3>
                        <p class="text-sm text-on-surface-variant mt-1">Pengumuman resmi institusi akan ditampilkan di bagian ini.</p>
                    </div>
                @endforelse
                <a href="{{ route('announcements') }}" class="inline-block mt-4 text-sm font-semibold text-primary hover:underline">Semua Pengumuman</a>
            </aside>
        </div>
    </section>

    {{-- 5. Visi dan Misi --}}
    <section class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px]">
        <div class="rounded-xl bg-primary text-on-primary p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 flex flex-col gap-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-primary-soft">Arah Kelembagaan</span>
                <h2 class="font-display text-headline-mobile lg:text-headline-lg">Visi &amp; Misi</h2>
                <p class="text-base text-primary-soft max-w-prose">{{ $vision }}</p>
                <a href="{{ route('profile') }}" class="self-start text-sm font-semibold text-on-primary hover:underline">Baca Profil Lengkap</a>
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
        </div>
    </section>

    {{-- 6. Program Studi --}}
    <section class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px]">
        <x-section-heading eyebrow="Pendidikan Tinggi" title="Program Studi"
                           description="Bidang keilmuan informatika yang menjadi fondasi pendidikan dan pengembangan karya mahasiswa di Institut Informatika." />
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($studyPrograms as $item)
                <x-study-program-card :item="$item" />
            @endforeach
        </div>
    </section>

    {{-- 7. Fasilitas --}}
    <section class="bg-surface-low border-y border-outline-variant/50">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px]">
            <x-section-heading eyebrow="Lingkungan Belajar" title="Fasilitas Kampus" />
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($facilities as $item)
                    <x-facility-card :item="$item" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. Portofolio Proyek Mahasiswa (ringkasan) --}}
    <section class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px]">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <x-section-heading eyebrow="Karya Mahasiswa" title="Portofolio Proyek Mahasiswa"
                               description="Proyek mahasiswa yang telah dipublikasikan. Gunakan filter tag pada halaman portofolio untuk menelusuri seluruh karya." />
            <a href="{{ route('projects.index') }}" class="mb-8 text-sm font-semibold text-primary hover:underline">Lihat Semua Portofolio</a>
        </div>

        @if ($featuredProjects->isEmpty())
            <div class="rounded-lg border border-dashed border-outline-variant bg-surface-lowest p-8 text-center">
                <h3 class="text-lg font-semibold">Belum ada proyek yang dipublikasikan</h3>
                <p class="text-sm text-on-surface-variant mt-1">Proyek mahasiswa yang telah diterbitkan akan tampil di bagian ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($featuredProjects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        @endif
    </section>
@endsection
