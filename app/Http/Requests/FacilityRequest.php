<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\GeneratesUniqueSlug;
use App\Models\Facility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class FacilityRequest extends FormRequest
{
    use GeneratesUniqueSlug;

    public function authorize(): bool
    {
        $facility = $this->route('facility');

        return (bool) $this->user()?->can(
            $facility ? 'update' : 'create',
            $facility ?? new Facility()
        );
    }

    protected function prepareForValidation(): void
    {
        $facility = $this->route('facility');
        $name = (string) $this->input('name', '');

        $this->merge([
            'slug' => $this->filled('slug')
                ? Str::slug($this->input('slug'))
                : ($facility?->slug ?? $this->uniqueSlug(Facility::class, $name, $facility?->id)),
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    public function rules(): array
    {
        $facility = $this->route('facility');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('facilities', 'slug')->ignore($facility?->id),
            ],
            'description' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer'],
            'is_published' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Slug fasilitas sudah digunakan.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}