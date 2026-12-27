<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TagRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        $tags = Tag::withCount('studentProjects')->orderBy('name')->paginate(15);

        return view('admin.tags.index', compact('tags'));
    }

    public function create(): View
    {
        return view('admin.tags.form', ['tag' => new Tag]);
    }

    public function store(TagRequest $request): RedirectResponse
    {
        $tag = Tag::create($request->safe()->only(['name', 'slug']));

        return redirect()->route('admin.tags.index')
            ->with('status', 'Tag "'.$tag->name.'" berhasil ditambahkan.');
    }

    public function edit(Tag $tag): View
    {
        return view('admin.tags.form', compact('tag'));
    }

    public function update(TagRequest $request, Tag $tag): RedirectResponse
    {
        $tag->update($request->safe()->only(['name', 'slug']));

        return redirect()->route('admin.tags.index')
            ->with('status', 'Tag "'.$tag->name.'" berhasil diperbarui.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $name = $tag->name;
        $tag->delete();

        return redirect()->route('admin.tags.index')
            ->with('status', 'Tag "'.$name.'" berhasil dihapus dari seluruh proyek.');
    }
}
