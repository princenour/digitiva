<?php

namespace Tests\Feature;

use App\Enums\RoleSlug;
use App\Models\Post;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DepartmentSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class TranslatableContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed([RoleSeeder::class, DepartmentSeeder::class]);
        config(['app.supported_locales' => ['fr', 'en']]);
    }

    private function service(array $attrs = []): Service
    {
        return Service::create($attrs + [
            'title' => 'Développement web', 'summary' => 'Sites sur mesure.', 'is_published' => true, 'sort_order' => 1,
        ]);
    }

    private function admin(): User
    {
        return User::factory()->create(['role_id' => Role::where('slug', RoleSlug::SuperAdmin->value)->value('id'), 'is_active' => true]);
    }

    public function test_french_is_shown_by_default(): void
    {
        $this->service(['title_en' => 'Web development']);

        $this->get('/services')->assertOk()->assertSee('Développement web')->assertDontSee('Web development');
    }

    public function test_english_is_shown_when_the_visitor_chooses_english(): void
    {
        $this->service(['title_en' => 'Web development', 'summary_en' => 'Custom websites.']);

        $this->withSession(['locale' => 'en'])->get('/services')
            ->assertOk()->assertSee('Web development')->assertSee('Custom websites.')
            ->assertDontSee('Sites sur mesure.');
    }

    public function test_french_is_the_fallback_when_the_english_text_is_empty(): void
    {
        $this->service(['title_en' => null, 'summary_en' => '   ']);

        $this->withSession(['locale' => 'en'])->get('/services')
            ->assertOk()->assertSee('Développement web')->assertSee('Sites sur mesure.');
    }

    public function test_blog_post_is_translated(): void
    {
        $post = Post::create([
            'title' => 'Bienvenue', 'body' => 'Texte français.', 'status' => 'published', 'published_at' => now()->subDay(),
            'title_en' => 'Welcome', 'body_en' => 'English text.',
        ]);

        $this->withSession(['locale' => 'en'])->get('/blog/'.$post->slug)
            ->assertOk()->assertSee('Welcome')->assertSee('English text.')->assertDontSee('Texte français.');
    }

    public function test_quote_form_lists_services_in_english(): void
    {
        $this->service(['title_en' => 'Web development']);

        $this->withSession(['locale' => 'en'])->get('/contact')->assertOk()->assertSee('Web development');
    }

    public function test_admin_forms_always_edit_the_raw_texts(): void
    {
        $service = $this->service(['title_en' => 'Web development']);

        $this->actingAs($this->admin())->withSession(['locale' => 'en'])
            ->get("/admin/services/{$service->id}/modifier")
            ->assertOk()
            ->assertSee('name="title"', false)->assertSee('value="Développement web"', false)
            ->assertSee('name="title_en"', false)->assertSee('value="Web development"', false);
    }

    public function test_admin_can_save_the_english_version_without_touching_the_french(): void
    {
        $service = $this->service();

        $this->actingAs($this->admin())->put("/admin/services/{$service->id}", [
            'title' => 'Développement web', 'summary' => 'Sites sur mesure.', 'is_published' => 1,
            'title_en' => 'Web development', 'summary_en' => 'Custom websites.',
        ])->assertSessionHasNoErrors();

        $service->refresh();
        $this->assertSame('Développement web', $service->getRawOriginal('title'));
        $this->assertSame('Web development', $service->getRawOriginal('title_en'));
        $this->assertSame('Custom websites.', $service->getRawOriginal('summary_en'));
    }

    public function test_translation_survives_the_cache_and_is_off_outside_the_public_site(): void
    {
        $service = $this->service(['title_en' => 'Web development']);
        $cached = unserialize(serialize(Service::find($service->id)));   // ce que fait un vrai cache

        app()->setLocale('en');

        request()->attributes->set('translate_content', true);
        $this->assertSame('Web development', $cached->title);

        request()->attributes->set('translate_content', false);          // administration
        $this->assertSame('Développement web', $cached->title);
    }

    public function test_home_cache_is_shared_between_languages(): void
    {
        // Vrai cache : les valeurs sont sérialisées, comme avec les fichiers, la base ou Redis.
        config(['cache.stores.array.serialize' => true]);
        Cache::forgetDriver('array');
        Cache::flush();
        $this->service(['title_en' => 'Web development']);

        $this->get('/')->assertOk()->assertSee('Développement web')->assertDontSee('Web development');
        $this->withSession(['locale' => 'en'])->get('/')->assertOk()->assertSee('Web development');
    }
}
