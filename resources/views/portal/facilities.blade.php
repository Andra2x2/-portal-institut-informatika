@extends('layouts.portal')

@section('title', 'Fasilitas')

@section('content')
    <div class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px]">
        <x-page-header eyebrow="Lingkungan Belajar" title="Fasilitas Kampus" description="Sarana dan layanan kampus yang mendukung kegiatan pembelajaran, praktik, dan pengembangan mahasiswa." />
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($facilities as $item)
                <x-facility-card :item="$item" />
            @endforeach
        </div>
    </div>
@endsection
