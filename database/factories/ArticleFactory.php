<?php

namespace Database\Factories;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titre = $this->faker->sentence;
        return [
            'titre' => $titre,
            'slug' => Str::slug($titre),
            'contenu' => $this->faker->paragraphs(3, true),
            'auteur' => $this->faker->name,
            'date_publication' => $this->faker->date,
        ];
    }
}
