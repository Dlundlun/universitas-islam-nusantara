<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        $title = fake()->sentence(5);

        return [
            'user_id' => null,
            'type' => Post::TYPE_BERITA,
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 9999),
            'category' => fake()->randomElement(['Akademik', 'Prestasi', 'Keislaman', 'Pengabdian']),
            'excerpt' => fake()->sentence(12),
            'content' => fake()->paragraphs(3, true),
            'image' => null,
            'published_at' => now(),
            'is_published' => true,
        ];
    }

    public function berita(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_BERITA,
        ]);
    }

    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_PENGUMUMAN,
            'category' => fake()->randomElement(['Akademik', 'Kemahasiswaan', 'Layanan Kampus']),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
