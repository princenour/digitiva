<?php

namespace Tests\Feature;

use App\Enums\RoleSlug;
use App\Models\QuoteRequest;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DepartmentSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Coque du back-office : navigation, indicateurs réels, confirmations, paramètres. */
class AdminShellTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['app.locale' => 'fr', 'app.supported_locales' => ['fr', 'en']]);
        $this->seed([RoleSeeder::class, DepartmentSeeder::class]);
    }

    private function user(RoleSlug $role): User
    {
        return User::factory()->create(['role_id' => Role::where('slug', $role->value)->value('id'), 'is_active' => true]);
    }

    private function quote(string $status): void
    {
        QuoteRequest::forceCreate(['name' => 'Client', 'email' => 'c@example.test', 'message' => 'Bonjour', 'status' => $status]);
    }

    public function test_dashboard_counts_only_pending_quotes_from_the_database(): void
    {
        $this->quote('new');
        $this->quote('new');
        $this->quote('closed');

        $html = $this->actingAs($this->user(RoleSlug::Admin))->get('/admin')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/>\s*2\s*<\/span>\s*<span class="mt-1\.5 block[^>]*>\s*Devis en attente/', $html);
        $this->assertStringContainsString('sur 3 au total', $html);
    }

    public function test_dashboard_and_navigation_follow_permissions(): void
    {
        $this->quote('new');

        $this->actingAs($this->user(RoleSlug::ContentEditor))->get('/admin')->assertOk()
            ->assertSee('Articles publiés')
            ->assertDontSee('Devis en attente')
            ->assertDontSee('Demandes de devis')
            ->assertDontSee('Utilisateurs');
    }

    public function test_destructive_actions_ask_for_confirmation(): void
    {
        $admin = $this->user(RoleSlug::Admin);
        \App\Models\Category::create(['name' => 'Test', 'slug' => 'test', 'type' => 'post']);

        $this->actingAs($admin)->get('/admin/categories')->assertOk()->assertSee('data-confirm=', false);
    }

    public function test_settings_feed_the_public_footer_and_default_description(): void
    {
        $admin = $this->user(RoleSlug::Admin);

        $this->actingAs($admin)->put('/admin/parametres', [
            'site_name' => 'DIGITIVA', 'footer_text' => 'Texte de pied de page personnalisé', 'seo_description' => 'Description SEO personnalisée',
        ])->assertSessionHasNoErrors();

        $this->assertSame('Texte de pied de page personnalisé', Setting::get('footer_text'));
        $this->get('/')->assertOk()->assertSee('Texte de pied de page personnalisé')->assertSee('content="Description SEO personnalisée"', false);
    }

    public function test_public_structured_data_is_valid_json(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);

        $data = json_decode($m[1], true);
        $this->assertSame('https://schema.org', $data['@context'] ?? null);
        $this->assertSame('Organization', $data['@type'] ?? null);
    }
}
