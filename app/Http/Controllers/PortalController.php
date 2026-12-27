<?php

namespace App\Http\Controllers;

use App\Data\PortalContent;
use App\Models\StudentProject;
use Illuminate\Contracts\View\View;

class PortalController extends Controller
{
    public function home(): View
    {
        return view('portal.home', [
            'welcome' => PortalContent::welcome(),
            'news' => PortalContent::news(),
            'announcements' => PortalContent::announcements(),
            'vision' => PortalContent::vision(),
            'missions' => PortalContent::missions(),
            'studyPrograms' => PortalContent::studyPrograms(),
            'facilities' => PortalContent::facilities(),
            'featuredProjects' => StudentProject::published()
                ->with('tags')
                ->latest('id')
                ->limit(3)
                ->get(),
        ]);
    }

    public function news(): View
    {
        return view('portal.news', [
            'news' => PortalContent::news(),
        ]);
    }

    public function announcements(): View
    {
        return view('portal.announcements', [
            'announcements' => PortalContent::announcements(),
        ]);
    }

    public function profile(): View
    {
        return view('portal.profile', [
            'welcome' => PortalContent::welcome(),
            'vision' => PortalContent::vision(),
            'missions' => PortalContent::missions(),
        ]);
    }

    public function studyPrograms(): View
    {
        return view('portal.study-programs', [
            'studyPrograms' => PortalContent::studyPrograms(),
        ]);
    }

    public function facilities(): View
    {
        return view('portal.facilities', [
            'facilities' => PortalContent::facilities(),
        ]);
    }
}
