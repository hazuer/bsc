<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use App\Models\Slide;
use Illuminate\Contracts\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', [
            'slides' => Slide::visible()->get(),
            'featuredServices' => Service::visible()->where('is_featured', true)->get(),
            'featuredProjects' => Project::visible()->where('is_featured', true)->limit(6)->get(),
            'services' => Service::visible()->pluck('title'),
        ]);
    }

    public function services(): View
    {
        return view('site.services', ['services' => Service::visible()->get()]);
    }

    public function service(Service $service): View
    {
        abort_unless($service->is_active, 404);

        return view('site.service', [
            'service' => $service,
            'projects' => $service->projects()->visible()->get(),
        ]);
    }

    public function projects(): View
    {
        $projects = Project::visible()->with('service')->get();

        return view('site.projects', [
            'projects' => $projects,
            'categories' => $projects->pluck('service')->filter()->unique('id')->sortBy('sort_order'),
        ]);
    }

    public function project(Project $project): View
    {
        abort_unless($project->is_active, 404);

        return view('site.project', ['project' => $project->load('service')]);
    }
}
