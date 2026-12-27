@props(['project'])

<a href="{{ route('projects.show', $project->slug) }}"
   class="group rounded-lg border border-outline-variant/55 bg-surface-lowest shadow-sm overflow-hidden flex flex-col h-full transition duration-100 hover:border-primary hover:shadow-md focus-visible:border-primary">
    <x-project-identity-panel :project="$project" />

    <div class="p-5 flex flex-col gap-2 flex-1">
        <div class="flex items-center justify-between gap-2">
            <span class="font-mono text-[13px] text-primary">{{ $project->study_program }}</span>
            @if ($project->year)
                <span class="text-xs text-on-surface-variant tabular-nums">{{ $project->year }}</span>
            @endif
        </div>
        <h3 class="text-lg font-semibold leading-snug line-clamp-2 group-hover:text-primary transition-colors duration-100">{{ $project->title }}</h3>
        <p class="text-sm text-on-surface-variant line-clamp-3">{{ $project->description }}</p>
        <div class="flex flex-wrap gap-1.5 pt-1 mt-auto">
            @forelse ($project->tags as $tag)
                <span class="rounded-full bg-primary-soft text-on-primary-soft px-2.5 py-0.5 text-xs font-medium">{{ $tag->name }}</span>
            @empty
                <span class="rounded-full bg-surface-container text-on-surface-variant px-2.5 py-0.5 text-xs font-medium">Belum ada tag</span>
            @endforelse
        </div>
    </div>

    <div class="px-5 py-3 bg-surface-low/70 border-t border-outline-variant/40 flex items-center justify-between gap-2 text-xs text-on-surface-variant">
        <span class="truncate">{{ $project->student_name }}</span>
        <span class="text-sm font-semibold text-primary shrink-0 group-hover:underline">Lihat Detail</span>
    </div>
</a>
