<?php

namespace App\Http\Requests\Admin;

use App\Models\Scholarship;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ScholarshipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $slugSource = $this->filled('slug') ? $this->input('slug') : $this->input('title');

        $documents = collect($this->input('documents', []))
            ->filter(fn ($row) => is_array($row) && trim((string) ($row['name'] ?? '')) !== '')
            ->values()
            ->map(fn (array $row, int $index) => [
                'name' => trim((string) $row['name']),
                'note' => filled($row['note'] ?? null) ? trim((string) $row['note']) : null,
                'is_required' => filter_var($row['is_required'] ?? false, FILTER_VALIDATE_BOOL),
                'sort_order' => isset($row['sort_order']) && $row['sort_order'] !== '' ? (int) $row['sort_order'] : ($index + 1),
            ])
            ->all();

        $steps = collect($this->input('steps', []))
            ->filter(fn ($row) => is_array($row) && trim((string) ($row['title'] ?? '')) !== '')
            ->values()
            ->map(fn (array $row, int $index) => [
                'title' => trim((string) $row['title']),
                'description' => filled($row['description'] ?? null) ? trim((string) $row['description']) : null,
                'sort_order' => isset($row['sort_order']) && $row['sort_order'] !== '' ? (int) $row['sort_order'] : ($index + 1),
            ])
            ->all();

        $deadlineType = $this->input('deadline_type', Scholarship::DEADLINE_FIXED);

        $this->merge([
            'slug' => Str::slug((string) $slugSource),
            'has_application_fee' => $this->boolean('has_application_fee'),
            'mark_verified' => $this->boolean('mark_verified'),
            'deadline' => $deadlineType === Scholarship::DEADLINE_FIXED ? ($this->input('deadline') ?: null) : null,
            'documents' => $documents,
            'steps' => $steps,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Scholarship|null $scholarship */
        $scholarship = $this->route('scholarship');

        return [
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'type' => ['required', Rule::in([Scholarship::TYPE_NATIONAL, Scholarship::TYPE_INTERNATIONAL])],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('scholarships', 'slug')->ignore($scholarship?->id)],
            'provider' => ['nullable', 'string', 'max:255'],
            'funding_type' => ['required', Rule::in([Scholarship::FUNDING_FULL, Scholarship::FUNDING_PARTIAL])],
            'summary' => ['required', 'string', 'max:5000'],
            'benefits' => ['nullable', 'string', 'max:20000'],
            'eligibility' => ['nullable', 'string', 'max:20000'],
            'ielts_requirement' => ['required', Rule::in([
                Scholarship::IELTS_REQUIRED,
                Scholarship::IELTS_OPTIONAL,
                Scholarship::IELTS_WAIVED_EPC,
                Scholarship::IELTS_NOT_REQUIRED,
            ])],
            'has_application_fee' => ['required', 'boolean'],
            'application_fee_note' => ['nullable', 'string', 'max:255'],
            'opens_at' => ['nullable', 'date'],
            'deadline_type' => ['required', Rule::in([
                Scholarship::DEADLINE_FIXED,
                Scholarship::DEADLINE_ROLLING,
                Scholarship::DEADLINE_VARIES,
            ])],
            'deadline' => ['nullable', 'date', 'required_if:deadline_type,'.Scholarship::DEADLINE_FIXED],
            'official_url' => ['required', 'url:http,https', 'max:500'],
            'status' => ['required', Rule::in([
                Scholarship::STATUS_DRAFT,
                Scholarship::STATUS_PUBLISHED,
                Scholarship::STATUS_ARCHIVED,
            ])],
            'mark_verified' => ['nullable', 'boolean'],
            'degree_level_ids' => ['required', 'array', 'min:1'],
            'degree_level_ids.*' => ['integer', 'exists:degree_levels,id'],
            'field_ids' => ['nullable', 'array'],
            'field_ids.*' => ['integer', 'exists:fields_of_study,id'],
            'documents' => ['nullable', 'array'],
            'documents.*.name' => ['required', 'string', 'max:255'],
            'documents.*.note' => ['nullable', 'string', 'max:1000'],
            'documents.*.is_required' => ['required', 'boolean'],
            'documents.*.sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'steps' => ['nullable', 'array'],
            'steps.*.title' => ['required', 'string', 'max:255'],
            'steps.*.description' => ['nullable', 'string', 'max:2000'],
            'steps.*.sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
