<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\GeneratesUniqueSlug;
use App\Models\ReligiousEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ReligiousEventRequest extends FormRequest
{
    use GeneratesUniqueSlug;

    public function authorize(): bool
    {
        $event = $this->route('agenda');

        return (bool) $this->user()?->can(
            $event ? 'update' : 'create',
            $event ?? new ReligiousEvent()
        );
    }

    protected function prepareForValidation(): void
    {
        $event = $this->route('agenda');
        $title = (string) $this->input('title', '');

        $this->merge([
            'slug' => $this->filled('slug')
                ? Str::slug($this->input('slug'))
                : ($event?->slug ?? $this->uniqueSlug(ReligiousEvent::class, $title, $event?->id)),
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    public function rules(): array
    {
        $event = $this->route('agenda');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('religious_events', 'slug')->ignore($event?->id),
            ],
            'category' => ['required', 'string', 'max:100'],
            'speaker' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:2048'],
            'is_published' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'ends_at.after' => 'Waktu selesai harus lebih lambat dari waktu mulai.',
            'slug.unique' => 'Slug agenda sudah digunakan.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
        ];
    }
}
