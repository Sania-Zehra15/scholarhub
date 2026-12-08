<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url:http,https', 'max:500'],
            'details' => ['nullable', 'string', 'max:3000'],
            'website' => ['nullable', 'max:0'], // honeypot
        ];
    }
}
