<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CacheSerializationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // Simule un vrai cache (fichier, base, Redis) : les valeurs sont sérialisées.
        config(['cache.stores.array.serialize' => true]);
        Cache::forgetDriver('array');
        Cache::flush();
    }

    public function test_home_page_works_with_a_serialized_cache(): void
    {
        $this->get('/')->assertOk(); // remplit le cache
        $this->get('/')->assertOk(); // relit le cache sérialisé
    }
}
