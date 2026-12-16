<?php

namespace Tests\Feature;

use App\Http\Requests\Site\AntiSpamRequest;
use App\Models\AcademyCourse;
use App\Models\Post;
use App\Models\QuoteRequest;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    /** Jeton généré « il y a 10 secondes » pour passer le délai minimal anti-spam. */
    private function token(): string
    {
        $this->travel(-10)->seconds();
        $t = AntiSpamRequest::token();
        $this->travelBack();

        return $t;
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/services', '/realisations', '/blog', '/academy', '/equipe', '/contact', '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_draft_and_scheduled_posts_are_hidden(): void
    {
        $draft = Post::create(['title' => 'Brouillon', 'body' => 'x', 'status' => 'draft']);
        $future = Post::create(['title' => 'Futur', 'body' => 'x', 'status' => 'published', 'published_at' => now()->addDay()]);
        $live = Post::create(['title' => 'En ligne', 'body' => 'x', 'status' => 'published', 'published_at' => now()->subMinute()]);

        $this->get("/blog/{$draft->slug}")->assertNotFound();
        $this->get("/blog/{$future->slug}")->assertNotFound();
        $this->get("/blog/{$live->slug}")->assertOk();
        $this->get('/blog')->assertSee('En ligne')->assertDontSee('Brouillon');
    }

    public function test_quote_request_is_saved_with_private_attachment(): void
    {
        Mail::fake();
        Storage::fake('local');
        $service = Service::create(['title' => 'Web', 'summary' => 's', 'is_published' => true]);

        $this->post('/contact', [
            'name' => 'Awa', 'email' => 'awa@example.com', 'service_id' => $service->id, 'budget' => 'tbd',
            'message' => 'Nous voulons un site vitrine moderne.', '_ts' => $this->token(), 'website' => '',
            'attachment' => UploadedFile::fake()->create('cahier.pdf', 100, 'application/pdf'),
        ])->assertRedirect('/contact');

        $quote = QuoteRequest::firstOrFail();
        $this->assertSame('new', $quote->status->value);
        Storage::disk('local')->assertExists($quote->attachment_path);
    }

    public function test_honeypot_blocks_bots(): void
    {
        $this->post('/contact', ['name' => 'Bot', 'email' => 'b@example.com', 'message' => str_repeat('spam ', 10),
            '_ts' => $this->token(), 'website' => 'http://spam'])->assertSessionHasErrors('form');
        $this->assertDatabaseCount('quote_requests', 0);
    }

    public function test_form_submitted_too_fast_is_rejected(): void
    {
        $this->post('/contact', ['name' => 'Rapide', 'email' => 'r@example.com', 'message' => str_repeat('abc ', 10),
            '_ts' => AntiSpamRequest::token(), 'website' => ''])->assertSessionHasErrors('form');
    }

    public function test_enrollment_respects_seats_and_duplicates(): void
    {
        Mail::fake();
        $course = AcademyCourse::create(['title' => 'Laravel', 'description' => 'd', 'seats' => 1, 'is_open' => true]);
        $send = fn (string $email) => $this->post("/academy/{$course->slug}/inscription", [
            'full_name' => 'Test', 'email' => $email, '_ts' => $this->token(), 'website' => '']);

        $send('a@example.com')->assertSessionHas('success');
        $send('a@example.com')->assertSessionHasErrors('form');          // doublon
        $send('b@example.com');                                           // complet => liste d'attente
        $this->assertDatabaseHas('enrollments', ['email' => 'b@example.com', 'status' => 'waitlisted']);
    }
}
