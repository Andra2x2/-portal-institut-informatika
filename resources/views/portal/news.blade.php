@extends('layouts.portal')

@section('title', 'Berita')

@section('content')
    <div class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px]">
        <x-page-header eyebrow="Kabar Kampus" title="Berita" description="Informasi dan kegiatan terbaru seputar kehidupan akademik di Institut Informatika." />
        @if (empty($news))
            <div class="rounded-lg border border-dashed border-outline-variant bg-surface-lowest p-8 lg:p-12 text-center">
                <h2 class="text-lg font-semibold">Belum ada berita yang diterbitkan</h2>
                <p class="text-sm text-on-surface-variant mt-1 max-w-prose mx-auto">Berita terbaru seputar kegiatan akademik dan institusi akan ditampilkan pada halaman ini.</p>
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center min-h-11 mt-4 rounded bg-primary text-on-primary px-5 py-2.5 text-sm font-semibold hover:bg-primary-container transition-colors duration-100">Kembali ke Beranda</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($news as $item)
                    <x-news-card :item="$item" />
                @endforeach
            </div>
        @endif
    </div>
@endsection
