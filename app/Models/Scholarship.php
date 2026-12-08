<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scholarship extends Model
{
    use HasFactory;

    public const TYPE_NATIONAL = 'national';

    public const TYPE_INTERNATIONAL = 'international';

    public const FUNDING_FULL = 'fully_funded';

    public const FUNDING_PARTIAL = 'partially_funded';

    public const IELTS_REQUIRED = 'required';

    public const IELTS_OPTIONAL = 'optional';

    public const IELTS_WAIVED_EPC = 'waived_epc';

    public const IELTS_NOT_REQUIRED = 'not_required';

    public const DEADLINE_FIXED = 'fixed';

    public const DEADLINE_ROLLING = 'rolling';

    public const DEADLINE_VARIES = 'varies';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'country_id',
        'type',
        'title',
        'slug',
        'provider',
        'funding_type',
        'summary',
        'benefits',
        'eligibility',
        'ielts_requirement',
        'has_application_fee',
        'application_fee_note',
        'opens_at',
        'deadline',
        'deadline_type',
        'official_url',
        'status',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'has_application_fee' => 'boolean',
            'opens_at' => 'date',
            'deadline' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function degreeLevels(): BelongsToMany
    {
        return $this->belongsToMany(DegreeLevel::class, 'degree_level_scholarship');
    }

    public function fieldsOfStudy(): BelongsToMany
    {
        return $this->belongsToMany(FieldOfStudy::class, 'field_scholarship', 'scholarship_id', 'field_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ScholarshipDocument::class)->orderBy('sort_order')->orderBy('id');
    }

    public function steps(): HasMany
    {
        return $this->hasMany(ScholarshipStep::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * Scholarships that are currently open (published and not past a fixed deadline).
     */
    public function scopeOpen(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->published()->where(function (Builder $q) use ($today) {
            $q->where('deadline_type', '!=', self::DEADLINE_FIXED)
                ->orWhereNull('deadline')
                ->orWhereDate('deadline', '>=', $today);
        });
    }

    public function scopeClosingSoon(Builder $query, int $days = 14): Builder
    {
        $today = now()->toDateString();
        $cutoff = now()->addDays($days)->toDateString();

        return $query->published()
            ->where('deadline_type', self::DEADLINE_FIXED)
            ->whereNotNull('deadline')
            ->whereDate('deadline', '>=', $today)
            ->whereDate('deadline', '<=', $cutoff)
            ->orderBy('deadline');
    }

    public function scopeNeedsVerification(Builder $query, int $staleDays = 60): Builder
    {
        $staleCutoff = now()->subDays($staleDays);
        $today = now()->toDateString();

        return $query->where('status', self::STATUS_PUBLISHED)
            ->where(function (Builder $q) use ($staleCutoff, $today) {
                $q->whereNull('verified_at')
                    ->orWhere('verified_at', '<', $staleCutoff)
                    ->orWhere(function (Builder $expired) use ($today) {
                        $expired->where('deadline_type', self::DEADLINE_FIXED)
                            ->whereNotNull('deadline')
                            ->whereDate('deadline', '<', $today);
                    });
            });
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $query->when($filters['type'] ?? null, fn (Builder $q, string $type) => $q->where('type', $type));

        $query->when($filters['country'] ?? null, function (Builder $q, string $countrySlug) {
            $q->whereHas('country', fn (Builder $c) => $c->where('slug', $countrySlug));
        });

        $query->when($filters['level'] ?? null, function (Builder $q, string $levelSlug) {
            $q->whereHas('degreeLevels', fn (Builder $l) => $l->where('slug', $levelSlug));
        });

        $query->when($filters['field'] ?? null, function (Builder $q, string $fieldSlug) {
            $q->whereHas('fieldsOfStudy', fn (Builder $f) => $f->where('slug', $fieldSlug));
        });

        $query->when($filters['funding'] ?? null, fn (Builder $q, string $funding) => $q->where('funding_type', $funding));

        $query->when($filters['ielts'] ?? null, fn (Builder $q, string $ielts) => $q->where('ielts_requirement', $ielts));

        if (isset($filters['fee']) && $filters['fee'] !== '') {
            if ($filters['fee'] === 'free') {
                $query->where('has_application_fee', false);
            } elseif ($filters['fee'] === 'paid') {
                $query->where('has_application_fee', true);
            }
        }

        $query->when($filters['q'] ?? null, function (Builder $q, string $search) {
            $term = '%'.trim($search).'%';
            $q->where(function (Builder $sub) use ($term) {
                $sub->where('title', 'like', $term)
                    ->orWhere('provider', 'like', $term)
                    ->orWhere('summary', 'like', $term);
            });
        });

        $sort = $filters['sort'] ?? 'deadline';
        match ($sort) {
            'latest' => $query->latest('created_at'),
            'title' => $query->orderBy('title'),
            default => $query->orderByRaw('CASE WHEN deadline IS NULL THEN 1 ELSE 0 END')
                ->orderBy('deadline')
                ->latest('created_at'),
        };

        return $query;
    }

    public function isExpired(): bool
    {
        return $this->deadline_type === self::DEADLINE_FIXED
            && $this->deadline !== null
            && $this->deadline->lt(now()->startOfDay());
    }

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_PUBLISHED && ! $this->isExpired();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
