<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@hasSection('title')@yield('title') — @endif Portal Institut Informatika</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen flex flex-col bg-surface text-on-surface font-sans antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-4 focus:z-50 focus:rounded focus:bg-primary focus:px-4 focus:py-2 focus:text-on-primary">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-40 bg-surface-lowest/95 backdrop-blur border-b border-outline-variant/60" x-data="{ open: false }">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-8 min-h-16 lg:min-h-20 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 lg:gap-3 min-w-0" aria-label="Portal Institut Informatika — beranda">
                <span class="w-9 h-9 lg:w-10 lg:h-10 rounded bg-primary text-on-primary grid place-items-center shrink-0 font-display text-xl" aria-hidden="true">II</span>
                <span class="text-base font-semibold leading-tight truncate">Portal Institut Informatika</span>
            </a>

            @php
                $navItems = [
                    ['route' => 'home', 'label' => 'Beranda'],
                    ['route' => 'profile', 'label' => 'Profil'],
                    ['route' => 'news', 'label' => 'Berita'],
                    ['route' => 'announcements', 'label' => 'Pengumuman'],
                    ['route' => 'study-programs', 'label' => 'Program Studi'],
                    ['route' => 'facilities', 'label' => 'Fasilitas'],
                    ['route' => 'projects.index', 'label' => 'Portofolio'],
                ];
            @endphp

            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1 bg-surface-low p-1 rounded-lg border border-outline-variant/40">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       @if (request()->routeIs($item['route'])) aria-current="page" @endif
                       class="px-2.5 xl:px-3.5 py-2 rounded text-sm font-semibold whitespace-nowrap transition-colors duration-100 hover:bg-surface-lowest hover:text-primary @if (request()->routeIs($item['route'])) bg-surface-lowest text-primary border border-outline-variant/40 @else text-on-surface-variant @endif">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <button type="button" @click="open = !open" :aria-expanded="open" aria-controls="mobile-nav"
                    class="lg:hidden inline-flex items-center gap-1.5 min-h-11 px-3 rounded bg-surface-lowest text-primary border border-outline-variant text-sm font-semibold shrink-0">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                Menu
            </button>
        </div>

        <nav id="mobile-nav" x-show="open" x-cloak aria-label="Menu mobile"
             class="lg:hidden bg-surface-lowest border-t border-outline-variant/40 px-4 py-3 flex flex-col gap-1">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}" @click="open = false"
                   @if (request()->routeIs($item['route'])) aria-current="page" @endif
                   class="px-3.5 py-2.5 rounded text-sm font-semibold @if (request()->routeIs($item['route'])) bg-primary-soft text-on-primary-soft @else text-on-surface hover:bg-surface-low @endif">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </header>

    <main id="konten-utama" class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-inverse-surface text-inverse-on-surface mt-auto">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-8 py-10 lg:py-12 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 flex flex-col gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-9 h-9 lg:w-10 lg:h-10 rounded bg-primary text-on-primary grid place-items-center shrink-0 font-display text-xl" aria-hidden="true">II</span>
                    <span class="text-lg font-semibold leading-tight">Portal Institut Informatika</span>
                </div>
                <p class="text-sm text-inverse-on-surface/80 max-w-prose">Media informasi institusi yang menyajikan profil, informasi akademik, dan portofolio karya mahasiswa Institut Informatika.</p>
            </div>
            <div class="lg:col-span-3 flex flex-col gap-2">
                <h2 class="text-sm font-semibold mb-1">Akademik</h2>
                <a href="{{ route('study-programs') }}" class="text-sm text-inverse-on-surface/80 hover:text-inverse-on-surface hover:underline">Program Studi</a>
                <a href="{{ route('facilities') }}" class="text-sm text-inverse-on-surface/80 hover:text-inverse-on-surface hover:underline">Fasilitas Kampus</a>
                <a href="{{ route('projects.index') }}" class="text-sm text-inverse-on-surface/80 hover:text-inverse-on-surface hover:underline">Portofolio Mahasiswa</a>
            </div>
            <div class="lg:col-span-4 flex flex-col gap-2">
                <h2 class="text-sm font-semibold mb-1">Layanan Kampus</h2>
                <a href="{{ route('news') }}" class="text-sm text-inverse-on-surface/80 hover:text-inverse-on-surface hover:underline">Berita</a>
                <a href="{{ route('announcements') }}" class="text-sm text-inverse-on-surface/80 hover:text-inverse-on-surface hover:underline">Pengumuman</a>
                <a href="{{ route('profile') }}" class="text-sm text-inverse-on-surface/80 hover:text-inverse-on-surface hover:underline">Profil &amp; Visi Misi</a>
            </div>
        </div>
        <div class="border-t border-inverse-on-surface/15">
            <div class="max-w-[1240px] mx-auto px-4 lg:px-8 py-4 flex flex-wrap items-center justify-between gap-2 text-xs text-inverse-on-surface/75">
                <span>© {{ date('Y') }} Portal Institut Informatika</span>
                <span>Portal ini dikembangkan sebagai proyek akademik.</span>
                <span>Sebagian konten merupakan data demonstrasi untuk keperluan akademik.</span>
            </div>
        </div>
    </footer>
</body>
</html>
