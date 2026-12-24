<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\GeneratesUniqueSlug;
use App\Models\SiteLink;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class SiteLinkRequest extends FormRequest
{
    use GeneratesUniqueSlug;

    public function authorize(): bool
    {
        $link = $this->route('link');

        return (bool) $this->user()?->can(
            $link ? 'update' : 'create',
            $link ?? new SiteLink()
        );
    }

    protected function prepareForValidation(): void
    {
        $link = $this->route('link');

        $this->merge([
            'slug' => $this->filled('slug')
                ? Str::slug($this->input('slug'))
                : ($link?->slug ?? $this->uniqueSlug(SiteLink::class, $link->label ?? 'link', $link?->id)),
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    public function rules(): array
    {
        $link = $this->route('link');

        return [
            'group_name' => ['required', 'string', 'max:100'],
            'label' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('site_links', 'slug')->ignore($link?->id),
            ],
            'sort_order' => ['nullable', 'integer'],
            'is_published' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Slug tautan sudah digunakan.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
        ];
    }
}