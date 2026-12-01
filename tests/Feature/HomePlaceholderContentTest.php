<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Les témoignages, chiffres de preuve et références légales de config/home.php sont fictifs
 * tant que le cabinet ne les a pas remplacés : ils ne doivent jamais s'afficher en production.
 */
class HomePlaceholderContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_placeholder_proof_is_hidden_when_not_published(): void
    {
        config(['home.show_placeholder_content' => false]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee(config('home.testimonials.title'), false)
            ->assertDontSee(config('home.legal.rccm'), false)
            ->assertSee(config('home.faq.items.0.q'), false)
            ->assertSee(config('home.process.title'), false);
    }

    public function test_placeholder_proof_is_visible_when_enabled(): void
    {
        config(['home.show_placeholder_content' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee(config('home.testimonials.title'), false)
            ->assertSee(config('home.legal.rccm'), false);
    }
}
