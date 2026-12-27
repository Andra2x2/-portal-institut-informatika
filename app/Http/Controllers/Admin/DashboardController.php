<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentProject;
use App\Models\Tag;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalProjects' => StudentProject::count(),
            'publishedProjects' => StudentProject::published()->count(),
            'draftProjects' => StudentProject::where('status', 'draft')->count(),
            'totalTags' => Tag::count(),
            'recentProjects' => StudentProject::with('tags')->latest('id')->limit(5)->get(),
            'tags' => Tag::withCount('studentProjects')->orderBy('name')->limit(8)->get(),
        ]);
    }
}
