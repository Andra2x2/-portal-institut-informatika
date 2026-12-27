@extends('layouts.portal')

@section('title', 'Program Studi')

@section('content')
    <div class="max-w-[1240px] mx-auto px-4 lg:px-8 py-12 lg:py-[72px]">
        <x-page-header eyebrow="Pendidikan Tinggi" title="Program Studi" description="Bidang keilmuan informatika yang menjadi fondasi pendidikan dan pengembangan karya mahasiswa di Institut Informatika." />
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($studyPrograms as $item)
                <x-study-program-card :item="$item" />
            @endforeach
        </div>
    </div>
@endsection
