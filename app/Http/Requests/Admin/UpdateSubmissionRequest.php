<?php

namespace App\Http\Requests\Admin;

use App\Models\Submission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                Submission::STATUS_PENDING,
                Submission::STATUS_APPROVED,
                Submission::STATUS_REJECTED,
            ])],
            'admin_notes' => ['nullable', 'string', 'max:3000'],
        ];
    }
}
