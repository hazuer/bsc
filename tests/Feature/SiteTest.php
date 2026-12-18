<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Mail::fake();
        $this->seed(ContentSeeder::class);
    }

    public function test_public_pages_load_with_the_new_brand(): void
    {
        $urls = ['/', '/services', '/projects'];

        foreach (Service::all() as $service) {
            $urls[] = "/services/{$service->slug}";
        }

        foreach (Project::visible()->get() as $project) {
            $urls[] = "/projects/{$project->slug}";
        }

        foreach ($urls as $url) {
            $this->get($url)->assertOk()->assertSee('Building Solutions Contractors')->assertDontSee('Building Solutions Pro');
        }
    }

    public function test_site_loads_without_any_content(): void
    {
        Project::query()->delete();
        Service::query()->delete();
        Setting::query()->delete();
        cache()->flush();

        foreach (['/', '/services', '/projects'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_hidden_records_are_not_public(): void
    {
        $this->get('/projects/rebecca')->assertNotFound();
        $this->get('/projects')->assertDontSee('Rebecca');

        Service::where('slug', 'roofing')->update(['is_active' => false]);
        $this->get('/services/roofing')->assertNotFound();
    }

    public function test_contact_message_is_stored_and_emailed(): void
    {
        $this->post('/contact', $this->message())->assertRedirect(route('home').'#contact')->assertSessionHas('contact_sent');

        $this->assertDatabaseHas('contact_messages', ['email' => 'jane@example.com', 'service' => 'Roofing']);
        Mail::assertSent(ContactMessageReceived::class, fn ($mail) => $mail->hasTo('contact@buildingsolutionspro.net') && str_contains($mail->render(), 'Jane'));
    }

    public function test_message_is_kept_when_email_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

        $this->post('/contact', $this->message())->assertSessionHas('contact_sent');
        $this->assertSame(1, ContactMessage::count());
    }

    public function test_invalid_and_spam_messages_are_rejected(): void
    {
        $this->post('/contact', $this->message(['email' => 'nope', 'service' => 'Hacking']))->assertSessionHasErrorsIn('contact', ['email', 'service']);
        $this->post('/contact', $this->message(['website' => 'http://spam.test']));

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingSent();
    }

    public function test_replaced_and_deleted_photos_are_removed_from_disk(): void
    {
        $project = Project::visible()->first();
        [$first, $second] = $project->gallery;

        $project->update(['gallery' => array_values(array_diff($project->gallery, [$first]))]);
        Storage::disk('public')->assertMissing($first)->assertExists($second);

        $project->delete();
        Storage::disk('public')->assertMissing($second);
    }

    private function message(array $overrides = []): array
    {
        return [...['name' => 'Jane Doe', 'email' => 'jane@example.com', 'phone' => '(555) 010-2000', 'service' => 'Roofing', 'message' => 'I need a new roof.'], ...$overrides];
    }

    public function test_staging_copy_asks_search_engines_not_to_index(): void
    {
        $this->get('/')->assertHeaderMissing('X-Robots-Tag')->assertDontSee('noindex');

        config(['site.noindex' => true]);

        foreach (['/', '/projects', '/admin/login'] as $path) {
            $this->get($path)->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        }
        $this->get('/')->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_search_finds_services_and_projects(): void
    {
        // Por título de proyecto, sin distinguir mayúsculas.
        $this->get('/search?q=yucca')->assertOk()
            ->assertSee('Pool Yucca Valley')
            ->assertSee('/projects/'.Project::where('title', 'Pool Yucca Valley')->value('slug'), false);

        // Por la lista de un servicio (columna JSON) y por el servicio de los proyectos.
        $this->get('/search?q=STAMPED')->assertOk()->assertSee('Concrete Work')->assertSee('Learn more');
        $this->get('/search?q=pool construction')->assertOk()->assertSee('Pool Desert Hot Springs')->assertSee('Swimming Sierra Surface');

        // Cada palabra debe aparecer.
        $this->get('/search?q=pool zzzz')->assertOk()->assertSee('No results')->assertDontSee('Pool Yucca Valley');

        // Lo oculto no aparece.
        $this->get('/search?q=rebecca')->assertOk()->assertSee('No results');
        Service::where('slug', 'roofing')->update(['is_active' => false]);
        $this->get('/search?q=roof installation')->assertOk()->assertDontSee('/services/roofing', false);

        // Vacío, una letra o comodines no listan todo.
        foreach (['', 'a', '%', '__'] as $query) {
            $this->get('/search?q='.urlencode($query))->assertOk()->assertDontSee('Pool Yucca Valley');
        }

        // Escapa lo que escribe el visitante y no se indexa.
        $this->get('/search?q='.urlencode('<script>x</script>'))->assertOk()
            ->assertDontSee('<script>x</script>', false)
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_every_page_has_the_search_box(): void
    {
        foreach (['/', '/services', '/projects'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('id="search-toggle"', false)
                ->assertSee('action="'.route('search').'"', false)
                ->assertDontSee('name="robots"', false);
        }
    }

    public function test_home_hero_shows_the_projects_chosen_for_it(): void
    {
        $hero = Project::visible()->where('in_hero', true)->whereNotNull('cover_image')->get();
        $this->assertNotEmpty($hero);

        $response = $this->get('/')->assertOk()->assertSee('class="hero cine"', false);
        foreach ($hero as $project) {
            $response->assertSee($project->title)->assertSee(route('projects.show', $project), false);
        }

        $response->assertSee('data-count="'.Project::where('is_active', true)->count().'"', false)
            ->assertSee('data-count="'.Service::where('is_active', true)->count().'"', false)
            ->assertSee('Years of Experience')
            ->assertSee('Request a Quote')->assertSee('See Our Work');

        // El hero no depende de "destacado": cada interruptor controla lo suyo.
        $chosen = $hero->first();
        Project::query()->update(['in_hero' => false]);
        Project::whereKey($chosen->id)->update(['in_hero' => true, 'is_featured' => false]);
        $this->get('/')->assertOk()->assertSee('01 / 01')->assertSee(route('projects.show', $chosen), false);

        // Los textos de los botones salen de Ajustes.
        Setting::put(['hero_button_quote' => 'Free Estimate', 'hero_button_work' => 'Our Portfolio']);
        $this->get('/')->assertSee('Free Estimate')->assertSee('Our Portfolio');

        // Sin proyectos en el hero vuelve a las fotos de respaldo.
        Project::query()->update(['in_hero' => false]);
        $this->get('/')->assertOk()->assertDontSee('cine-caption', false)->assertSee('hero-slider', false);
    }
}
