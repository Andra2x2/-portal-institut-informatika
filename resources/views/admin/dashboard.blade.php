@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <span class="text-xs font-semibold uppercase tracking-wider text-primary">Ringkasan Sistem</span>
            <h1 class="font-display text-headline-mobile lg:text-headline-lg">Dashboard Admin Portal</h1>
        </div>
        <a href="{{ route('admin.projects.create') }}"
           class="min-h-11 inline-flex items-center justify-center gap-2 rounded bg-primary text-on-primary px-5 text-sm font-semibold hover:bg-primary-container self-start sm:self-auto">
            + Tambah Proyek
        </a>
    </div>

    <section aria-label="Metrik Utama" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-lg border border-outline-variant/55 bg-surface-lowest p-5 flex flex-col gap-1">
            <span class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant">Total Proyek</span>
            <span class="font-display text-3xl tabular-nums">{{ $totalProjects }}</span>
            <a href="{{ route('admin.projects.index') }}" class="text-xs font-semibold text-primary hover:underline">Kelola proyek &rarr;</a>
        </div>
        <div class="rounded-lg border border-outline-variant/55 bg-surface-lowest p-5 flex flex-col gap-1">
            <span class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant">Proyek Terbit</span>
            <span class="font-display text-3xl tabular-nums">{{ $publishedProjects }}</span>
            <span class="text-xs text-on-surface-variant">Tampil di portal publik</span>
        </div>
        <div class="rounded-lg border border-outline-variant/55 bg-surface-lowest p-5 flex flex-col gap-1">
            <span class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant">Proyek Draf</span>
            <span class="font-display text-3xl tabular-nums">{{ $draftProjects }}</span>
            <span class="text-xs text-on-surface-variant">Tidak tampil di portal publik</span>
        </div>
        <div class="rounded-lg border border-outline-variant/55 bg-surface-lowest p-5 flex flex-col gap-1">
            <span class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant">Total Tag</span>
            <span class="font-display text-3xl tabular-nums">{{ $totalTags }}</span>
            <a href="{{ route('admin.tags.index') }}" class="text-xs font-semibold text-primary hover:underline">Kelola tag &rarr;</a>
        </div>
    </section>

    <section class="rounded-lg border border-outline-variant/55 bg-surface-lowest overflow-hidden">
        <div class="px-5 py-4 border-b border-outline-variant/40 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-lg font-semibold">Proyek Terbaru</h2>
            <a href="{{ route('admin.projects.index') }}" class="text-sm font-semibold text-primary hover:underline">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-low text-xs uppercase tracking-wider text-on-surface-variant">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Judul Proyek</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/40">
                    @forelse ($recentProjects as $project)
                        <tr>
                            <td class="px-5 py-3">
                                <div class="font-semibold">{{ $project->title }}</div>
                                <div class="text-xs text-on-surface-variant">{{ $project->student_name }}</div>
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold @if ($project->status === 'published') bg-success-container text-on-success-container @else bg-warning-container text-on-surface @endif">
                                    {{ $project->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('admin.projects.edit', $project) }}" class="text-sm font-semibold text-primary hover:underline">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-6 text-center text-on-surface-variant">Belum ada proyek. <a href="{{ route('admin.projects.create') }}" class="text-primary font-semibold hover:underline">Tambah proyek pertama</a>.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-lg border border-outline-variant/55 bg-surface-lowest overflow-hidden">
        <div class="px-5 py-4 border-b border-outline-variant/40 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-lg font-semibold">Tag</h2>
            <a href="{{ route('admin.tags.index') }}" class="text-sm font-semibold text-primary hover:underline">Kelola tag</a>
        </div>
        <div class="p-5 flex flex-wrap gap-2">
            @forelse ($tags as $tag)
                <a href="{{ route('admin.tags.edit', $tag) }}"
                   class="inline-flex items-center gap-2 rounded-full bg-primary-soft text-on-primary-soft px-3 py-1.5 text-sm font-medium hover:border hover:border-primary">
                    {{ $tag->name }}
                    <span class="text-xs tabular-nums opacity-80">{{ $tag->student_projects_count }}</span>
                </a>
            @empty
                <p class="text-sm text-on-surface-variant">Belum ada tag. <a href="{{ route('admin.tags.create') }}" class="text-primary font-semibold hover:underline">Tambah tag pertama</a>.</p>
            @endforelse
        </div>
    </section>
@endsection
