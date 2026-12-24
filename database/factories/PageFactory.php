<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    protected $model = Page::class;

    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'type' => Page::TYPE_SAMBUTAN,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 9999),
            'title' => $title,
            'excerpt' => fake()->sentence(10),
            'content' => fake()->paragraphs(2, true),
            'author_name' => fake()->name(),
            'author_position' => 'Rektor Universitas Islam Nusantara',
            'image' => null,
            'sort_order' => 0,
            'is_published' => true,
        ];
    }

    public function sambutan(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Page::TYPE_SAMBUTAN,
        ]);
    }

    public function visi(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Page::TYPE_VISI,
            'title' => 'Visi',
            'author_name' => null,
            'author_position' => null,
        ]);
    }

    public function misi(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Page::TYPE_MISI,
            'title' => 'Misi',
            'author_name' => null,
            'author_position' => null,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
