<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — Portal Institut Informatika</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen flex flex-col bg-surface text-on-surface font-sans antialiased">
    <header class="max-w-5xl w-full mx-auto px-4 py-6 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:underline min-h-11">
            <span aria-hidden="true">&larr;</span> Kembali ke Portal Publik
        </a>
        <span class="font-mono text-[13px] text-on-surface-variant hidden sm:inline">PANEL ADMINISTRASI</span>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-8">
        <section class="w-full max-w-md bg-surface-lowest rounded-xl border border-outline-variant/60 p-6 lg:p-8 flex flex-col gap-6"
                 x-data="{ showPassword: false }">
            <div class="flex flex-col gap-3">
                <div class="flex items-center gap-3">
                    <span class="w-11 h-11 rounded bg-primary text-on-primary grid place-items-center shrink-0 font-display text-xl" aria-hidden="true">II</span>
                    <div class="flex flex-col min-w-0">
                        <span class="text-base font-semibold leading-tight">Portal Institut Informatika</span>
                        <span class="text-xs text-on-surface-variant">Panel Administrasi</span>
                    </div>
                </div>
                <div class="pt-3 border-t border-outline-variant/40 flex flex-col gap-1">
                    <h1 class="font-display text-headline-mobile text-on-surface">Masuk Admin</h1>
                    <p class="text-sm text-on-surface-variant">Gunakan akun admin yang sah untuk mengelola proyek mahasiswa dan tag.</p>
                </div>
            </div>

            @if (session('status'))
                <div role="status" class="rounded-md border border-on-success-container/25 bg-success-container text-on-success-container px-4 py-3 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-md border border-error/30 bg-error-container text-on-error-container px-4 py-3 text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="flex flex-col gap-4">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="text-sm font-semibold">Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="w-full min-h-11 rounded border border-outline-variant bg-surface-lowest px-3.5 py-2 text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary"
                           placeholder="admin@contoh.id">
                    @error('email')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="text-sm font-semibold">Kata Sandi</span>
                    <span class="relative flex items-center">
                        <input :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
                               class="w-full min-h-11 rounded border border-outline-variant bg-surface-lowest pl-3.5 pr-14 py-2 text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                        <button type="button" @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                class="absolute right-1 min-h-9 px-2.5 text-xs font-semibold text-primary">
                            <span x-text="showPassword ? 'Sembunyikan' : 'Lihat'"></span>
                        </button>
                    </span>
                    @error('password')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="inline-flex items-center gap-2.5 text-sm text-on-surface-variant cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary">
                    <span>Pertahankan sesi masuk</span>
                </label>

                <button type="submit"
                        class="min-h-11 w-full rounded bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="rounded-md bg-surface-low border border-outline-variant/40 p-3.5 text-xs text-on-surface-variant">
                Akun admin dibuat melalui <span class="font-mono">php artisan admin:create-account</span> atau seeder dengan variabel lingkungan. Kredensial tidak disimpan di repository.
            </div>
        </section>
    </main>

    <footer class="max-w-5xl w-full mx-auto px-4 py-6 text-center text-xs text-on-surface-variant">
        Portal Institut Informatika • Panel Administrasi
    </footer>
</body>
</html>
