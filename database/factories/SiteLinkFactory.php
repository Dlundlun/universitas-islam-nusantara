<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    protected $model = SiteLink::class;

    public function definition(): array
    {
        return [
            'group_name' => 'sistem-informasi',
            'label' => fake()->words(3, true),
            'url' => fake()->url(),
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
