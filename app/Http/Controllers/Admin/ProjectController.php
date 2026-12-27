<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\StudentProject;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = StudentProject::with('tags')->latest('id')->paginate(10);

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new StudentProject(['status' => 'draft']),
            'tags' => Tag::orderBy('name')->get(),
            'selectedTags' => [],
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['thumbnail', 'tags']);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $this->storeThumbnail($request->file('thumbnail'));
        }

        $project = StudentProject::create($data);
        $project->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.projects.index')
            ->with('status', 'Proyek "'.$project->title.'" berhasil ditambahkan.');
    }

    public function edit(StudentProject $project): View
    {
        return view('admin.projects.form', [
            'project' => $project->load('tags'),
            'tags' => Tag::orderBy('name')->get(),
            'selectedTags' => $project->tags->pluck('id')->all(),
        ]);
    }

    public function update(ProjectRequest $request, StudentProject $project): RedirectResponse
    {
        $data = $request->safe()->except(['thumbnail', 'tags']);

        if ($request->hasFile('thumbnail')) {
            $oldThumbnail = $project->thumbnail_path;
            $data['thumbnail_path'] = $this->storeThumbnail($request->file('thumbnail'));
        }

        $project->update($data);
        $project->tags()->sync($request->input('tags', []));

        if (isset($oldThumbnail)) {
            $this->deleteUploadedThumbnail($oldThumbnail);
        }

        return redirect()->route('admin.projects.index')
            ->with('status', 'Proyek "'.$project->title.'" berhasil diperbarui.');
    }

    public function destroy(StudentProject $project): RedirectResponse
    {
        $thumbnail = $project->thumbnail_path;
        $title = $project->title;
        $project->delete();
        $this->deleteUploadedThumbnail($thumbnail);

        return redirect()->route('admin.projects.index')
            ->with('status', 'Proyek "'.$title.'" berhasil dihapus.');
    }

    private function storeThumbnail(UploadedFile $file): string
    {
        $directory = public_path('images/projects');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = $file->hashName();
        $file->move($directory, $filename);

        return 'images/projects/'.$filename;
    }

    private function deleteUploadedThumbnail(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'images/projects/')) {
            return;
        }

        $fullPath = public_path($path);

        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
