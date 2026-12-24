<?php

namespace Database\Factories;

use App\Models\ReligiousEvent;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ReligiousEvent>
 */
class ReligiousEventFactory extends Factory
{
    protected $model = ReligiousEvent::class;

    public function definition(): array
    {
        $title = 'Kajian '.fake()->unique()->words(3, true);
        $startsAt = fake()->dateTimeBetween('+1 day', '+3 months');

        return [
            'user_id' => null,
            'title' => ucfirst($title),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 9999),
            'category' => fake()->randomElement([
                'Kajian Rutin',
                'Tafsir & Hadis',
                'Tasawuf & Akhlak',
                'Fiqih Muamalah',
                'Kuliah Umum',
            ]),
            'speaker' => fake()->name(),
            'location' => 'Masjid Kampus Al-Hikmah',
            'starts_at' => $startsAt,
            'ends_at' => (clone $startsAt)->modify('+2 hours'),
            'description' => fake()->paragraphs(2, true),
            'image' => null,
            'is_published' => true,
        ];
    }

    public function past(): static
    {
        return $this->state(function (array $attributes): array {
            $startsAt = fake()->dateTimeBetween('-3 months', '-1 day');

            return [
                'starts_at' => $startsAt,
                'ends_at' => (clone $startsAt)->modify('+2 hours'),
            ];
        });
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
