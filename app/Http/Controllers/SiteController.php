<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use App\Models\Slide;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', [
            'slides' => Slide::visible()->get(),
            // Hero: los proyectos marcados con foto; si no hay, se usan las fotos de respaldo.
            'heroProjects' => Project::visible()->where('in_hero', true)->whereNotNull('cover_image')->with('service')->limit(8)->get(),
            'stats' => [
                'projects' => Project::where('is_active', true)->count(),
                'services' => Service::where('is_active', true)->count(),
            ],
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

    public function search(Request $request): View
    {
        $query = Str::limit(trim((string) $request->query('q')), 100, '');

        // Cada palabra debe aparecer en alguno de los campos.
        $words = collect(preg_split('/\s+/', $query, -1, PREG_SPLIT_NO_EMPTY))
            ->filter(fn (string $word) => mb_strlen($word) >= 2)
            ->take(6);

        $match = function (Builder $builder, array $columns) use ($words): void {
            foreach ($words as $word) {
                $like = '%'.mb_strtolower(addcslashes($word, '%_\\')).'%';
                $builder->where(function (Builder $where) use ($columns, $like) {
                    foreach ($columns as $column) {
                        // lower(): las columnas JSON comparan distinguiendo mayúsculas.
                        $where->orWhereRaw('lower('.$where->getGrammar()->wrap($column).') like ?', [$like]);
                    }
                });
            }
        };

        $services = collect();
        $projects = collect();

        if ($words->isNotEmpty()) {
            $services = Service::visible()
                ->tap(fn (Builder $builder) => $match($builder, ['title', 'summary', 'description', 'items']))
                ->get();

            $projects = Project::visible()->with('service')
                ->where(function (Builder $builder) use ($match) {
                    $builder->where(fn (Builder $own) => $match($own, ['title', 'location', 'summary', 'description']))
                        ->orWhereHas('service', fn (Builder $service) => $service->where('is_active', true)
                            ->tap(fn (Builder $inner) => $match($inner, ['title'])));
                })
                ->get();
        }

        return view('site.search', [
            'query' => $query,
            'searched' => $words->isNotEmpty(),
            'services' => $services,
            'projects' => $projects,
        ]);
    }
}
