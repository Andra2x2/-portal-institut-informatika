@extends('admin.layouts.admin')

@section('title', 'Kelola Tag')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <span class="text-xs font-semibold uppercase tracking-wider text-primary">Kategori Portofolio</span>
            <h1 class="font-display text-headline-mobile lg:text-headline-lg">Kelola Tag</h1>
            <p class="text-sm text-on-surface-variant">Menampilkan {{ $tags->total() }} tag. Satu tag dapat dipasang pada banyak proyek.</p>
        </div>
        <a href="{{ route('admin.tags.create') }}"
           class="min-h-11 inline-flex items-center justify-center gap-2 rounded bg-primary text-on-primary px-5 text-sm font-semibold hover:bg-primary-container self-start sm:self-auto">
            + Tambah Tag
        </a>
    </div>

    <div class="rounded-lg border border-outline-variant/55 bg-surface-lowest overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm min-w-[560px]">
                <thead class="bg-surface-low text-xs uppercase tracking-wider text-on-surface-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold">Nama Tag</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Slug</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Jumlah Proyek</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/40">
                    @forelse ($tags as $tag)
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $tag->name }}</td>
                            <td class="px-4 py-3 font-mono text-[13px] text-on-surface-variant">{{ $tag->slug }}</td>
                            <td class="px-4 py-3 tabular-nums">{{ $tag->student_projects_count }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.tags.edit', $tag) }}"
                                       class="min-h-9 inline-flex items-center px-3 rounded border border-outline-variant text-sm font-semibold text-primary hover:bg-surface-low">
                                        Edit
                                    </a>
                                    @php($deleteMessage = 'Hapus tag "'.$tag->name.'"? Tag akan dilepas dari '.$tag->student_projects_count.' proyek tanpa menghapus proyeknya.')
                                    <x-admin.delete-form :action="route('admin.tags.destroy', $tag)"
                                                         title="Hapus tag"
                                                         :message="$deleteMessage" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-on-surface-variant">
                                Belum ada tag. <a href="{{ route('admin.tags.create') }}" class="text-primary font-semibold hover:underline">Tambah tag</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($tags->hasPages())
        <div>{{ $tags->links() }}</div>
    @endif
@endsection
