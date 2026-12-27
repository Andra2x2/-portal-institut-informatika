@extends('layouts.portal')

@section('title', 'Portofolio Proyek Mahasiswa')

@section('content')
    <div class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px]">
        <x-page-header eyebrow="Karya Mahasiswa" title="Portofolio Proyek Mahasiswa"
                       description="Jelajahi karya proyek mahasiswa Institut Informatika, lengkap dengan gambar, deskripsi, dan kategori tag." />

        <x-tag-filter :tags="$tags" :tag-slug="$tagSlug" :count="$projects->total()" :total="$totalProjects" />

        @if ($tagSlug && ! $tags->contains('slug', $tagSlug))
            <p class="mt-4 rounded-lg bg-tertiary-container text-on-tertiary-container px-4 py-3 text-sm">
                Tag "<span class="font-semibold">{{ $tagSlug }}</span>" tidak ditemukan. Pilih tag lain atau tampilkan semua proyek.
            </p>
        @endif

        @if ($projects->isEmpty())
            <div class="mt-6 rounded-lg border border-dashed border-outline-variant bg-surface-lowest p-8 text-center">
                <h2 class="text-lg font-semibold">Proyek tidak ditemukan</h2>
                <p class="text-sm text-on-surface-variant mt-1">Belum ada proyek yang sesuai dengan filter ini. Pilih tag lain atau tampilkan semua proyek.</p>
                <a href="{{ route('projects.index') }}" class="inline-flex items-center justify-center min-h-11 mt-4 rounded bg-primary text-on-primary px-5 py-2.5 text-sm font-semibold hover:bg-primary-container transition-colors duration-100">
                    Semua Proyek
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">
                @foreach ($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
@endsection
