<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $projectId = $this->route('project')?->getKey();

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'required',
                'string',
                'max:220',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('student_projects', 'slug')->ignore($projectId),
            ],
            'student_name' => ['required', 'string', 'max:150'],
            'study_program' => ['nullable', 'string', 'max:150'],
            'year' => ['nullable', 'integer', 'between:1990,2100'],
            'description' => ['required', 'string', 'max:5000'],
            'thumbnail' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'repository_url' => ['nullable', 'string', 'max:255', 'url', 'regex:/^https?:\/\//i'],
            'demo_url' => ['nullable', 'string', 'max:255', 'url', 'regex:/^https?:\/\//i'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'tags' => ['required', 'array', 'min:1'],
            'tags.*' => ['required', 'integer', 'distinct', Rule::exists('tags', 'id')],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul proyek wajib diisi.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
            'slug.unique' => 'Slug ini sudah digunakan proyek lain.',
            'student_name.required' => 'Nama mahasiswa atau tim wajib diisi.',
            'description.required' => 'Deskripsi proyek wajib diisi.',
            'thumbnail.mimes' => 'Gambar harus berformat JPG, PNG, atau WebP.',
            'thumbnail.max' => 'Ukuran gambar maksimal 2 MB.',
            'repository_url.url' => 'Tautan repository harus berupa URL http/https yang valid.',
            'demo_url.url' => 'Tautan demo harus berupa URL http/https yang valid.',
            'repository_url.regex' => 'Tautan repository harus diawali http:// atau https://.',
            'demo_url.regex' => 'Tautan demo harus diawali http:// atau https://.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'tags.required' => 'Pilih minimal satu tag.',
            'tags.min' => 'Pilih minimal satu tag.',
            'tags.*.exists' => 'Ada tag yang tidak ditemukan.',
        ];
    }
}
