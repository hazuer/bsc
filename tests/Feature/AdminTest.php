<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Services\Pages\EditService;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(ContentSeeder::class);
    }

    public function test_panel_requires_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/projects')->assertRedirect('/admin/login');
    }

    public function test_every_section_loads(): void
    {
        $this->actingAs(User::factory()->create());
        $service = Service::first()->id;
        $project = Project::first()->id;

        foreach (['', '/services', '/services/create', "/services/$service/edit", '/projects', '/projects/create', "/projects/$project/edit", '/slides', '/contact-messages', '/users', '/settings'] as $path) {
            $this->get("/admin$path")->assertOk();
        }
    }

    public function test_panel_explains_what_controls_the_hero(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/projects')->assertSee('En hero')->assertSee('Destacado');
        $this->get('/admin/projects/'.Project::first()->id.'/edit')
            ->assertSee('Mostrar en el hero')->assertSee('hasta 8 proyectos')->assertSee('Proyecto destacado');
        $this->get('/admin/slides')->assertSee('Fotos de respaldo del hero')->assertSee('ningún proyecto tiene activado');
        $this->get('/admin/settings')->assertSee('Botón de cotización')->assertSee('Botón de proyectos');
    }

    public function test_edit_buttons_in_the_lists_open_the_form(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['services', 'projects'] as $section) {
            $html = $this->get("/admin/{$section}")->assertOk()->getContent();
            $this->assertSame(1, preg_match("~/admin/{$section}/[^\"/]+/edit~", $html, $match));
            $this->get($match[0])->assertOk();
        }
    }

    public function test_project_with_photos_can_be_created_and_published(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(CreateProject::class)->fillForm([
            'title' => 'New Kitchen',
            'service_id' => Service::where('slug', 'remodeling')->value('id'),
            'cover_image' => UploadedFile::fake()->image('cover.jpg', 800, 600),
            'gallery' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
            'is_active' => true,
        ])->call('create')->assertHasNoFormErrors();

        $project = Project::where('slug', 'new-kitchen')->firstOrFail();
        $this->assertCount(2, $project->gallery);
        Storage::disk('public')->assertExists([$project->cover_image, ...$project->gallery]);
        $this->get('/projects/new-kitchen')->assertOk()->assertSee('New Kitchen');
    }

    public function test_service_edit_is_shown_on_the_site(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(EditService::class, ['record' => Service::where('slug', 'roofing')->value('id')])
            ->fillForm(['summary' => 'Brand new roofing text.'])->call('save')->assertHasNoFormErrors();

        $this->get('/services/roofing')->assertSee('Brand new roofing text.');
    }

    public function test_settings_are_saved_and_shown(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageSettings::class)
            ->fillForm(['phone' => '(760) 555-0100', 'map_embed_url' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18&amp;hl=en" width="600"></iframe>'])
            ->call('save')->assertHasNoFormErrors();

        $this->assertSame('https://www.google.com/maps/embed?pb=!1m18&hl=en', Setting::get('map_embed_url'));
        $this->get('/')->assertSee('(760) 555-0100')->assertSee('We build quality.');

        Livewire::test(ManageSettings::class)->fillForm(['map_embed_url' => 'https://evil.test/maps'])->call('save')->assertHasFormErrors(['map_embed_url']);
    }

    public function test_opening_a_message_marks_it_as_read(): void
    {
        $this->actingAs(User::factory()->create());
        $message = ContactMessage::create(['name' => 'Jane', 'email' => 'jane@example.com', 'phone' => '5550102000', 'service' => 'Roofing', 'message' => 'Hello']);

        Livewire::test(ManageContactMessages::class)->mountTableAction('view', $message)->assertHasNoErrors();

        $this->assertNotNull($message->fresh()->read_at);
    }
}
