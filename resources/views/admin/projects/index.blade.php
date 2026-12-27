@extends('admin.layouts.admin')

@section('title', 'Kelola Proyek')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <span class="text-xs font-semibold uppercase tracking-wider text-primary">Portofolio Mahasiswa</span>
            <h1 class="font-display text-headline-mobile lg:text-headline-lg">Kelola Proyek</h1>
            <p class="text-sm text-on-surface-variant">Menampilkan {{ $projects->total() }} proyek (termasuk draf).</p>
        </div>
        <a href="{{ route('admin.projects.create') }}"
           class="min-h-11 inline-flex items-center justify-center gap-2 rounded bg-primary text-on-primary px-5 text-sm font-semibold hover:bg-primary-container self-start sm:self-auto">
            + Tambah Proyek
        </a>
    </div>

    <div class="rounded-lg border border-outline-variant/55 bg-surface-lowest overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm min-w-[760px]">
                <thead class="bg-surface-low text-xs uppercase tracking-wider text-on-surface-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold">Proyek</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Mahasiswa / Tim</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Tag</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/40">
                    @forelse ($projects as $project)
                        <tr>
                            <td class="px-4 py-3 align-top">
                                <div class="font-semibold">{{ $project->title }}</div>
                                <div class="font-mono text-xs text-on-surface-variant">{{ $project->slug }}</div>
                                <div class="text-xs text-on-surface-variant">{{ $project->study_program ?? 'Prodi belum diisi' }} @if ($project->year) • {{ $project->year }} @endif</div>
                            </td>
                            <td class="px-4 py-3 align-top">{{ $project->student_name }}</td>
                            <td class="px-4 py-3 align-top">
                                <div class="flex flex-wrap gap-1 max-w-[220px]">
                                    @forelse ($project->tags as $tag)
                                        <span class="rounded-full bg-primary-soft text-on-primary-soft px-2 py-0.5 text-xs font-medium">{{ $tag->name }}</span>
                                    @empty
                                        <span class="text-xs text-on-surface-variant">Belum ada tag</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-4 py-3 align-top">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold @if ($project->status === 'published') bg-success-container text-on-success-container @else bg-warning-container text-on-surface @endif">
                                    {{ $project->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 align-top text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.projects.edit', $project) }}"
                                       class="min-h-9 inline-flex items-center px-3 rounded border border-outline-variant text-sm font-semibold text-primary hover:bg-surface-low">
                                        Edit
                                    </a>
                                    @php($deleteMessage = 'Hapus proyek "'.$project->title.'"? Relasi tag pada proyek ini juga akan dihapus.')
                                    <x-admin.delete-form :action="route('admin.projects.destroy', $project)"
                                                         title="Hapus proyek"
                                                         :message="$deleteMessage" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-on-surface-variant">
                                Belum ada proyek. <a href="{{ route('admin.projects.create') }}" class="text-primary font-semibold hover:underline">Tambah proyek</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($projects->hasPages())
        <div>{{ $projects->links() }}</div>
    @endif
@endsection
