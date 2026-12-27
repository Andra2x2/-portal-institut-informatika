@extends('layouts.portal')

@section('title', $project->title)

@section('content')
    <div class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px]">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 mb-8">
            <a href="{{ route('projects.index') }}" class="text-sm font-semibold text-primary hover:underline">Kembali ke Portofolio</a>
            <span class="text-on-surface-variant" aria-hidden="true">/</span>
            <span class="text-sm text-on-surface-variant">{{ $project->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 flex flex-col gap-4">
                <div class="flex flex-wrap gap-1.5">
                    @forelse ($project->tags as $tag)
                        <a href="{{ route('projects.index', ['tag' => $tag->slug]) }}"
                           class="rounded-full bg-primary-soft text-on-primary-soft px-3 py-1 text-xs font-medium hover:bg-primary-container hover:text-on-primary transition-colors duration-100">
                            {{ $tag->name }}
                        </a>
                    @empty
                        <span class="rounded-full bg-surface-container text-on-surface-variant px-3 py-1 text-xs font-medium">Belum ada tag</span>
                    @endforelse
                </div>

                <h1 class="font-display text-display-mobile lg:text-display-lg text-on-surface">{{ $project->title }}</h1>
                @php($projectMeta = array_filter([$project->student_name, $project->study_program ?: null, $project->year ? (string) $project->year : null]))
                <p class="text-base text-on-surface-variant max-w-prose">{{ implode(' • ', $projectMeta) }}</p>

                @if ($project->demo_url || $project->repository_url)
                    <div class="flex flex-wrap gap-2.5 pt-1">
                        @if ($project->demo_url)
                            <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center min-h-11 rounded bg-primary text-on-primary px-5 py-2.5 text-sm font-semibold hover:bg-primary-container transition-colors duration-100">Buka Demo</a>
                        @endif
                        @if ($project->repository_url)
                            <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center min-h-11 rounded bg-surface-lowest text-primary border border-outline-variant px-5 py-2.5 text-sm font-semibold hover:bg-surface-low transition-colors duration-100">Repositori Kode</a>
                        @endif
                    </div>
                @endif
            </div>

            <div class="lg:col-span-5 rounded-lg overflow-hidden border border-outline-variant/50 shadow-sm">
                <x-project-identity-panel :project="$project" size="detail" />
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mt-10 lg:mt-12">
            <section class="lg:col-span-8 rounded-lg border border-outline-variant/50 bg-surface-lowest p-6 lg:p-8">
                <h2 class="text-2xl font-semibold mb-4">Deskripsi Proyek</h2>
                <p class="text-base text-on-surface-variant whitespace-pre-line">{{ $project->description }}</p>
            </section>

            <aside class="lg:col-span-4 rounded-lg border border-outline-variant/50 bg-surface-lowest p-6">
                <h2 class="text-lg font-semibold mb-4">Informasi Proyek</h2>
                <dl class="flex flex-col gap-3">
                    <div class="pb-3 border-b border-outline-variant/40">
                        <dt class="text-xs text-on-surface-variant">Nama mahasiswa / tim</dt>
                        <dd class="text-sm font-medium">{{ $project->student_name }}</dd>
                    </div>
                    @if ($project->study_program)
                        <div class="pb-3 border-b border-outline-variant/40">
                            <dt class="text-xs text-on-surface-variant">Program studi</dt>
                            <dd class="text-sm font-medium">{{ $project->study_program }}</dd>
                        </div>
                    @endif
                    @if ($project->year)
                        <div class="pb-3 border-b border-outline-variant/40">
                            <dt class="text-xs text-on-surface-variant">Tahun</dt>
                            <dd class="font-mono text-[13px] tabular-nums">{{ $project->year }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs text-on-surface-variant">Status</dt>
                        <dd class="text-sm font-medium text-primary">Terpublikasi</dd>
                    </div>
                </dl>
            </aside>
        </div>
    </div>
@endsection
