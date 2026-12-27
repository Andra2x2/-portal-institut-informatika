@extends('layouts.portal')

@section('title', 'Pengumuman')

@section('content')
    <div class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px]">
        <x-page-header eyebrow="Informasi Institusi" title="Pengumuman" description="Pengumuman resmi seputar kegiatan akademik dan layanan institusi." />
        @if (empty($announcements))
            <div class="rounded-lg border border-dashed border-outline-variant bg-surface-lowest p-8 lg:p-12 text-center">
                <h2 class="text-lg font-semibold">Belum ada pengumuman</h2>
                <p class="text-sm text-on-surface-variant mt-1 max-w-prose mx-auto">Pengumuman resmi institusi akan ditampilkan pada halaman ini.</p>
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center min-h-11 mt-4 rounded bg-primary text-on-primary px-5 py-2.5 text-sm font-semibold hover:bg-primary-container transition-colors duration-100">Kembali ke Beranda</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($announcements as $index => $item)
                    <x-announcement-card :item="$item" :highlight="$index === 0" />
                @endforeach
            </div>
        @endif
    </div>
@endsection
