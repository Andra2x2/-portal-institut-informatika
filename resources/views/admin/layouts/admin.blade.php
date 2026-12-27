<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@hasSection('title')@yield('title') — @endif Panel Admin | Portal Institut Informatika</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen flex flex-col lg:flex-row bg-surface text-on-surface font-sans antialiased">
    @php
        $navItems = [
            ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Dashboard'],
            ['route' => 'admin.projects.index', 'pattern' => 'admin.projects.*', 'label' => 'Proyek Mahasiswa'],
            ['route' => 'admin.tags.index', 'pattern' => 'admin.tags.*', 'label' => 'Kelola Tag'],
        ];
    @endphp

    <!-- Mobile top bar -->
    <header class="lg:hidden sticky top-0 z-40 bg-surface-lowest border-b border-outline-variant/60"
            x-data="{ open: false }">
        <div class="px-4 min-h-16 flex items-center justify-between gap-3">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                <span class="w-9 h-9 rounded bg-primary text-on-primary grid place-items-center shrink-0 font-display text-xl" aria-hidden="true">II</span>
                <span class="flex flex-col min-w-0">
                    <span class="text-base font-semibold leading-tight truncate">Panel Admin</span>
                    <span class="text-xs text-on-surface-variant truncate">{{ Auth::user()?->name }}</span>
                </span>
            </a>
            <button type="button" @click="open = !open" :aria-expanded="open" aria-controls="admin-mobile-nav"
                    class="inline-flex items-center gap-1.5 min-h-11 px-3 rounded border border-outline-variant text-primary bg-surface-lowest text-sm font-semibold shrink-0">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                Menu
            </button>
        </div>
        <nav id="admin-mobile-nav" x-show="open" x-cloak aria-label="Navigasi Admin Mobile"
             class="bg-surface-lowest border-t border-outline-variant/40 px-4 py-3 flex flex-col gap-1">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}" @click="open = false"
                   @if (request()->routeIs($item['pattern'])) aria-current="page" @endif
                   class="min-h-11 px-3.5 py-2.5 rounded text-sm font-semibold @if (request()->routeIs($item['pattern'])) bg-primary-soft text-on-primary-soft @else text-on-surface hover:bg-surface-low @endif">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ route('home') }}" class="min-h-11 px-3.5 py-2.5 rounded border border-outline-variant text-primary text-sm font-semibold text-center">
                Lihat Portal Publik
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="min-h-11 w-full px-3.5 py-2.5 rounded text-sm font-semibold text-error hover:bg-error-container/40">
                    Keluar
                </button>
            </form>
        </nav>
    </header>

    <!-- Desktop sidebar -->
    <aside class="hidden lg:flex lg:flex-col lg:w-64 shrink-0 bg-surface-lowest border-r border-outline-variant/50 min-h-screen justify-between p-6">
        <div class="flex flex-col gap-8">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="w-10 h-10 rounded bg-primary text-on-primary grid place-items-center shrink-0 font-display text-xl" aria-hidden="true">II</span>
                <span class="flex flex-col min-w-0">
                    <span class="text-base font-semibold leading-tight truncate">Panel Admin</span>
                    <span class="text-xs text-on-surface-variant truncate">Portal Institut Informatika</span>
                </span>
            </a>
            <nav aria-label="Navigasi Admin" class="flex flex-col gap-1">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       @if (request()->routeIs($item['pattern'])) aria-current="page" @endif
                       class="min-h-11 px-3.5 py-2.5 rounded text-sm font-semibold @if (request()->routeIs($item['pattern'])) bg-primary-soft text-on-primary-soft @else text-on-surface-variant hover:bg-surface-low hover:text-primary @endif">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="flex flex-col gap-3 pt-5 border-t border-outline-variant/40">
            <div class="flex flex-col min-w-0">
                <span class="text-sm font-semibold truncate">{{ Auth::user()?->name }}</span>
                <span class="text-xs text-on-surface-variant truncate">{{ Auth::user()?->email }}</span>
            </div>
            <a href="{{ route('home') }}" class="min-h-11 inline-flex items-center justify-center rounded border border-outline-variant text-primary text-sm font-semibold hover:bg-surface-low">
                Lihat Portal Publik
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="min-h-11 w-full rounded border border-outline-variant text-error text-sm font-semibold hover:bg-error-container/40">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 min-w-0 px-4 lg:px-8 py-6 lg:py-10 flex flex-col gap-6">
        @if (session('status'))
            <div role="status" class="rounded-md border border-on-success-container/25 bg-success-container text-on-success-container px-4 py-3 text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
