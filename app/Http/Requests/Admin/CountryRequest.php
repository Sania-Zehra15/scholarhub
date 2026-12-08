<?php

namespace App\Http\Requests\Admin;

use App\Models\Country;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CountryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $slugSource = $this->filled('slug') ? $this->input('slug') : $this->input('name');

        $this->merge([
            'slug' => Str::slug((string) $slugSource),
            'code' => $this->filled('code') ? strtoupper(trim((string) $this->input('code'))) : null,
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Country|null $country */
        $country = $this->route('country');

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', Rule::unique('countries', 'slug')->ignore($country?->id)],
            'code' => ['nullable', 'string', 'max:10'],
            'flag' => ['nullable', 'string', 'max:20'],
            'overview' => ['nullable', 'string', 'max:10000'],
            'study_system' => ['nullable', 'string', 'max:10000'],
            'living_cost' => ['nullable', 'string', 'max:10000'],
            'language_info' => ['nullable', 'string', 'max:10000'],
            'visa_info' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
