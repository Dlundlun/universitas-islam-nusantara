<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    protected $model = HeroSlide::class;

    public function definition(): array
    {
        return [
            'badge' => 'Universitas Islam Nusantara',
            'title' => fake()->sentence(6),
            'description' => fake()->paragraph(),
            'image' => null,
            'cta_label' => 'Selengkapnya',
            'cta_url' => '/profil',
            'secondary_label' => null,
            'secondary_url' => null,
            'sort_order' => 0,
            'is_published' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
