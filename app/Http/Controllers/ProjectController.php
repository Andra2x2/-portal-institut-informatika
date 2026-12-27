<?php

namespace App\Http\Controllers;

use App\Models\StudentProject;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $tagSlug = $request->query('tag');
        $tagSlug = is_string($tagSlug) ? trim($tagSlug) : null;

        $query = StudentProject::published()->with('tags');

        if ($tagSlug !== null && $tagSlug !== '') {
            $query->whereHas('tags', fn ($tags) => $tags->where('slug', $tagSlug));
        }

        return view('portal.projects.index', [
            'projects' => $query->latest('id')->paginate(9)->withQueryString(),
            'tags' => Tag::orderBy('name')->get(),
            'tagSlug' => $tagSlug,
            'totalProjects' => StudentProject::published()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $project = StudentProject::published()
            ->with('tags')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('portal.projects.show', [
            'project' => $project,
        ]);
    }
}
