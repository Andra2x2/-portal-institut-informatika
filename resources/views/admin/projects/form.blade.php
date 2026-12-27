@extends('admin.layouts.admin')

@section('title', $project->exists ? 'Edit Proyek' : 'Tambah Proyek')

@section('content')
    @php($isEdit = $project->exists)

    <div class="flex flex-col gap-1">
        <a href="{{ route('admin.projects.index') }}" class="text-sm font-semibold text-primary hover:underline self-start">&larr; Kembali ke daftar proyek</a>
        <span class="text-xs font-semibold uppercase tracking-wider text-primary">{{ $isEdit ? 'Perbarui Data' : 'Data Baru' }}</span>
        <h1 class="font-display text-headline-mobile lg:text-headline-lg">{{ $isEdit ? 'Edit Proyek Mahasiswa' : 'Tambah Proyek Mahasiswa' }}</h1>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-md border border-error/30 bg-error-container text-on-error-container px-4 py-3 text-sm">
            <p class="font-semibold mb-1">Periksa kembali formulir:</p>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $isEdit ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
          enctype="multipart/form-data"
          class="rounded-lg border border-outline-variant/55 bg-surface-lowest p-5 lg:p-6 flex flex-col gap-5 max-w-3xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="flex flex-col gap-1.5 sm:col-span-2">
                <span class="text-sm font-semibold">Judul proyek <span class="text-error">*</span></span>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required maxlength="200"
                       class="min-h-11 rounded border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary @error('title') border-error @enderror">
                @error('title') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5 sm:col-span-2">
                <span class="text-sm font-semibold">Slug (URL ramah dibaca) <span class="text-error">*</span></span>
                <input type="text" name="slug" value="{{ old('slug', $project->slug) }}" required maxlength="220"
                       placeholder="contoh: sistem-pemantauan-iot"
                       class="min-h-11 rounded border border-outline-variant px-3.5 py-2 font-mono text-[13px] focus:border-primary focus:ring-1 focus:ring-primary @error('slug') border-error @enderror">
                @error('slug') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="text-sm font-semibold">Nama mahasiswa / tim <span class="text-error">*</span></span>
                <input type="text" name="student_name" value="{{ old('student_name', $project->student_name) }}" required maxlength="150"
                       class="min-h-11 rounded border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary @error('student_name') border-error @enderror">
                @error('student_name') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="text-sm font-semibold">Program studi</span>
                <input type="text" name="study_program" value="{{ old('study_program', $project->study_program) }}" maxlength="150"
                       class="min-h-11 rounded border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary @error('study_program') border-error @enderror">
                @error('study_program') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="text-sm font-semibold">Tahun proyek</span>
                <input type="number" name="year" value="{{ old('year', $project->year) }}" min="1990" max="2100"
                       class="min-h-11 rounded border border-outline-variant px-3.5 py-2 text-sm tabular-nums focus:border-primary focus:ring-1 focus:ring-primary @error('year') border-error @enderror">
                @error('year') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="text-sm font-semibold">Status publikasi <span class="text-error">*</span></span>
                <select name="status" required
                        class="min-h-11 rounded border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary @error('status') border-error @enderror">
                    @foreach (['draft' => 'Draft (tidak tampil di publik)', 'published' => 'Published (tampil di publik)'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $project->status ?? 'draft') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5 sm:col-span-2">
                <span class="text-sm font-semibold">Deskripsi proyek <span class="text-error">*</span></span>
                <textarea name="description" rows="5" required maxlength="5000"
                          class="rounded border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary @error('description') border-error @enderror">{{ old('description', $project->description) }}</textarea>
                @error('description') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
            </label>

            <div class="flex flex-col gap-1.5 sm:col-span-2">
                <span class="text-sm font-semibold">Gambar / thumbnail proyek</span>
                @if ($isEdit && $project->thumbnail_path)
                    <div class="flex items-center gap-3 p-3 rounded border border-outline-variant/50 bg-surface-low">
                        <div class="w-28 shrink-0 rounded overflow-hidden border border-outline-variant/50">
                            <x-project-identity-panel :project="$project" />
                        </div>
                        <span class="text-xs text-on-surface-variant">Panel identitas proyek saat ini. Kosongkan field gambar untuk mempertahankan thumbnail saat ini.</span>
                    </div>
                @endif
                <input type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                       class="block w-full text-sm file:mr-3 file:rounded file:border file:border-outline-variant file:bg-surface-low file:px-3 file:py-2 file:text-sm file:font-semibold file:text-primary @error('thumbnail') border-error @enderror">
                <span class="text-xs text-on-surface-variant">JPG, PNG, atau WebP • maksimal 2 MB.</span>
                @error('thumbnail') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
            </div>

            <label class="flex flex-col gap-1.5">
                <span class="text-sm font-semibold">URL repository</span>
                <input type="url" name="repository_url" value="{{ old('repository_url', $project->repository_url) }}" maxlength="255"
                       placeholder="https://..."
                       class="min-h-11 rounded border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary @error('repository_url') border-error @enderror">
                @error('repository_url') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="text-sm font-semibold">URL demo</span>
                <input type="url" name="demo_url" value="{{ old('demo_url', $project->demo_url) }}" maxlength="255"
                       placeholder="https://..."
                       class="min-h-11 rounded border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary @error('demo_url') border-error @enderror">
                @error('demo_url') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
            </label>

            <fieldset class="sm:col-span-2 flex flex-col gap-2">
                <legend class="text-sm font-semibold">Tag <span class="text-error">*</span> (pilih satu atau lebih)</legend>
                @php($selected = array_map('intval', (array) old('tags', $selectedTags)))
                <div class="flex flex-wrap gap-2">
                    @forelse ($tags as $tag)
                        <label class="inline-flex items-center gap-2 rounded border border-outline-variant px-3 py-2 text-sm cursor-pointer hover:bg-surface-low @if (in_array($tag->id, $selected, true)) bg-primary-soft text-on-primary-soft border-primary @endif">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selected, true)) class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary">
                            <span>{{ $tag->name }}</span>
                            <span class="font-mono text-xs opacity-75">{{ $tag->slug }}</span>
                        </label>
                    @empty
                        <p class="text-sm text-on-surface-variant">Belum ada tag. <a href="{{ route('admin.tags.create') }}" class="text-primary font-semibold hover:underline">Buat tag terlebih dahulu</a>.</p>
                    @endforelse
                </div>
                @error('tags') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
                @error('tags.*') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
            </fieldset>
        </div>

        <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-outline-variant/40">
            <button type="submit" class="min-h-11 rounded bg-primary text-on-primary px-5 text-sm font-semibold hover:bg-primary-container">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Proyek' }}
            </button>
            <a href="{{ route('admin.projects.index') }}" class="min-h-11 inline-flex items-center rounded border border-outline-variant px-5 text-sm font-semibold text-primary hover:bg-surface-low">
                Batal
            </a>
        </div>
    </form>
@endsection
