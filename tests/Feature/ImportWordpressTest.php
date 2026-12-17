<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImportWordpressTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(ContentSeeder::class);
        Http::preventStrayRequests();
    }

    public function test_remodeling_is_imported_once_and_panel_edits_are_kept(): void
    {
        Http::fake(['buildingsolutionspro.net/*' => Http::response(UploadedFile::fake()->image('p.jpg', 2000, 1000)->getContent())]);

        $this->artisan('site:import-wordpress', ['file' => 'remodeling'])->assertSuccessful();

        $projects = Project::whereHas('service', fn ($query) => $query->where('slug', 'remodeling'))->get();
        $this->assertCount(12, $projects);
        $this->assertTrue($projects->every(fn (Project $project) => $project->is_active && count($project->gallery) <= 12));
        $this->assertDatabaseMissing('projects', ['title' => 'Rebecca']);
        $this->assertSame('specialty-other', Service::orderByDesc('sort_order')->value('slug'));
        $this->assertSame(1600, getimagesizefromstring(Storage::disk('public')->get($projects[0]->cover_image))[0]);
        $this->get('/projects/rebecca-remodel')->assertOk();
        $this->get('/services/electrical')->assertOk();

        $projects[0]->update(['summary' => 'Editado en el panel']);
        $this->artisan('site:import-wordpress', ['file' => 'remodeling'])->assertSuccessful();

        $this->assertSame('Editado en el panel', $projects[0]->fresh()->summary);
        $this->assertSame(15, Service::count());
    }

    public function test_the_other_services_are_imported(): void
    {
        Http::fake(['buildingsolutionspro.net/*' => Http::response(UploadedFile::fake()->image('p.jpg', 40, 30)->getContent())]);

        $this->artisan('site:import-wordpress', ['file' => 'remodeling'])->assertSuccessful();
        $this->artisan('site:import-wordpress', ['file' => 'other-services'])->assertSuccessful();

        $this->assertSame(0, Project::where('is_active', false)->count());
        $this->assertSame(0, Service::whereNull('image')->count());
        $this->assertTrue(Service::all()->every(fn (Service $service) => $service->projects()->exists()));
        $this->assertTrue(Project::all()->every(fn (Project $project) => count($project->gallery) <= 12));
        $this->get('/projects')->assertOk()->assertSee('Mexican Consulate Roofing');
    }

    public function test_a_missing_photo_leaves_the_project_untouched(): void
    {
        Http::fake(['*' => Http::response('', 404)]);

        $this->artisan('site:import-wordpress', ['file' => 'remodeling'])->assertFailed();

        $this->assertDatabaseHas('projects', ['title' => 'Rebecca', 'is_active' => false]);
    }
}
