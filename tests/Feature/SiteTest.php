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
}
