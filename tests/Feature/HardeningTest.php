<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_login_and_admin_pages_are_not_cacheable(): void
    {
        $this->get('/connexion')->assertHeader('Cache-Control');
        $this->assertStringContainsString('no-store', $this->get('/connexion')->headers->get('Cache-Control'));
    }

    public function test_custom_404_page(): void
    {
        $this->get('/page-qui-n-existe-pas')->assertNotFound()->assertSee('Page introuvable');
    }

    public function test_home_cache_is_invalidated_when_content_changes(): void
    {
        Service::create(['title' => 'Premier service', 'summary' => 's', 'is_published' => true]);
        $this->get('/')->assertSee('Premier service');

        Service::create(['title' => 'Second service', 'summary' => 's', 'is_published' => true]);
        $this->get('/')->assertSee('Second service');   // sans invalidation, il resterait caché 10 min
    }

    public function test_language_can_be_switched_to_english(): void
    {
        config(['app.supported_locales' => ['fr', 'en']]);

        $this->post('/langue/en')->assertRedirect();
        $this->get('/contact')->assertSee('Request a quote');
        $this->post('/langue/xx')->assertNotFound();
    }

    public function test_validation_messages_are_in_french(): void
    {
        config(['app.supported_locales' => ['fr', 'en']]);

        $this->withSession(['locale' => 'fr'])->post('/contact', [])
            ->assertSessionHasErrors('name');
        $this->assertStringContainsString('obligatoire', session('errors')->first('name'));
    }

    public function test_backup_command_refuses_unsupported_driver(): void
{
    if (config('database.default') !== 'sqlite') {
        $this->markTestSkipped('Ce test suppose une base SQLite.');
    }

    $this->artisan('app:backup')->assertFailed(); // SQLite en test
}
}
