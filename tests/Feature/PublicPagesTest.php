<?php

namespace Tests\Feature;

use App\Enums\ArticleStatus;
use App\Models\Article;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_pages_and_sitemap_return_200(): void
    {
        $urls = [
            '/',
            '/services',
            '/services/tenue-de-livres',
            '/services/conseil-fiscal',
            '/services/droit-fiscal',
            '/diagnostic',
            '/a-propos',
            '/blog',
            '/blog/controle-fiscal-dgi-benin-5-pieces-verifiees',
            '/rendez-vous',
            '/contact',
            '/mentions-legales',
            '/confidentialite',
            '/styleguide',
            '/sitemap.xml',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200, "Failed asserting 200 for {$url}");
        }
    }

    public function test_home_contains_brand_h1_and_structured_data(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('<h1', false)
            ->assertSee('International Fisc Solving', false)
            ->assertSee('AccountingService', false)
            ->assertSee('Orpheric Joris TOKPO', false);
    }

    public function test_unknown_service_renders_custom_404(): void
    {
        $response = $this->get('/services/service-inexistant');

        $response->assertStatus(404)
            ->assertSee('Page introuvable', false);
    }

    public function test_draft_article_is_not_publicly_accessible(): void
    {
        $draft = Article::factory()->create([
            'slug' => 'article-brouillon-prive',
            'statut' => ArticleStatus::Brouillon,
            'published_at' => null,
        ]);

        $this->get('/blog/'.$draft->slug)->assertStatus(404);
    }
}
