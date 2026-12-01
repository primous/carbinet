<?php

namespace Database\Factories;

use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titre = fake()->sentence(6);

        return [
            'titre' => $titre,
            'slug' => Str::slug($titre).'-'.fake()->unique()->numberBetween(100, 999),
            'categorie' => fake()->randomElement(['Conformité DGI', 'Fiscalité PME', 'Droit des affaires', 'Diaspora & Investissement']),
            'extrait' => fake()->paragraph(2),
            'contenu' => fake()->paragraphs(5, true),
            'meta_title' => $titre,
            'meta_description' => fake()->sentence(14),
            'statut' => ArticleStatus::Publie,
            'published_at' => now()->subDays(fake()->numberBetween(1, 30)),
        ];
    }
}
