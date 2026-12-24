<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\GeneratesUniqueSlug;
use App\Models\HeroSlide;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class HeroSlideRequest extends FormRequest
{
    use GeneratesUniqueSlug;

    public function authorize(): bool
    {
        $slide = $this->route('slide');

        return (bool) $this->user()?->can(
            $event ? 'update' : 'create',
            $event ?? new HeroSlide()
        );
    }

    protected function prepareForValidation(): void
    {
        $slide = $this->route('slide');
        $title = (string) $this->input('title', '');

        $this->merge([
            'slug' => $this->filled('slug')
                ? Str::slug($this->input('slug'))
                : ($slide?->slug ?? $this->uniqueSlug(HeroSlide::class, $title, $slide?->id)),
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    public function rules(): array
    {
        $slide = $this->route('slide');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('hero_slides', 'slug')->ignore($slide?->id),
            ],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['required', 'boolean'],
            'cta_label' => ['nullable', 'string', 'max:255'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'secondary_label' => ['nullable', 'string', 'max:255'],
            'secondary_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Slug slide sudah digunakan.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}