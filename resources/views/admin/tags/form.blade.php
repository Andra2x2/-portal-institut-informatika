@extends('admin.layouts.admin')

@section('title', $tag->exists ? 'Edit Tag' : 'Tambah Tag')

@section('content')
    @php($isEdit = $tag->exists)

    <div class="flex flex-col gap-1">
        <a href="{{ route('admin.tags.index') }}" class="text-sm font-semibold text-primary hover:underline self-start">&larr; Kembali ke daftar tag</a>
        <span class="text-xs font-semibold uppercase tracking-wider text-primary">{{ $isEdit ? 'Perbarui Data' : 'Data Baru' }}</span>
        <h1 class="font-display text-headline-mobile lg:text-headline-lg">{{ $isEdit ? 'Edit Tag' : 'Tambah Tag Baru' }}</h1>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-md border border-error/30 bg-error-container text-on-error-container px-4 py-3 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $isEdit ? route('admin.tags.update', $tag) : route('admin.tags.store') }}"
          class="rounded-lg border border-outline-variant/55 bg-surface-lowest p-5 lg:p-6 flex flex-col gap-4 max-w-xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <label class="flex flex-col gap-1.5">
            <span class="text-sm font-semibold">Nama tag <span class="text-error">*</span></span>
            <input type="text" name="name" value="{{ old('name', $tag->name) }}" required maxlength="100"
                   placeholder="Contoh: Keamanan Siber"
                   class="min-h-11 rounded border border-outline-variant px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary @error('name') border-error @enderror">
            @error('name') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="text-sm font-semibold">Slug <span class="text-error">*</span></span>
            <input type="text" name="slug" value="{{ old('slug', $tag->slug) }}" required maxlength="120"
                   placeholder="keamanan-siber"
                   class="min-h-11 rounded border border-outline-variant px-3.5 py-2 font-mono text-[13px] focus:border-primary focus:ring-1 focus:ring-primary @error('slug') border-error @enderror">
            <span class="text-xs text-on-surface-variant">Huruf kecil, angka, dan tanda hubung.</span>
            @error('slug') <span class="text-xs font-medium text-error">{{ $message }}</span> @enderror
        </label>

        <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-outline-variant/40">
            <button type="submit" class="min-h-11 rounded bg-primary text-on-primary px-5 text-sm font-semibold hover:bg-primary-container">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Tag' }}
            </button>
            <a href="{{ route('admin.tags.index') }}" class="min-h-11 inline-flex items-center rounded border border-outline-variant px-5 text-sm font-semibold text-primary hover:bg-surface-low">
                Batal
            </a>
        </div>
    </form>
@endsection
