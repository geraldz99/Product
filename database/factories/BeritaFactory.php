<?php

namespace Database\Factories;

use App\Models\Berita;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Berita>
 */
class BeritaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(6);
        return [
            'title' => $title,
            'slug' => \Illuminate\Support\Str::slug($title),
            'content' => fake()->paragraphs(5, true),
            'image' => 'berita/placeholder.jpg',
            'category' => fake()->randomElement(['Teknologi', 'Edukasi', 'Kesehatan', 'Olahraga', 'Politik', 'Gaya Hidup']),
            'tags' => implode(', ', fake()->words(3)),
            'author' => fake()->name(),
            'status' => fake()->randomElement(['published', 'draft']),
        ];
    }
}
