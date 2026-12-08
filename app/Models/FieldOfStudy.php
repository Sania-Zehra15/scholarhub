<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class FieldOfStudy extends Model
{
    use HasFactory;

    protected $table = 'fields_of_study';

    protected $fillable = [
        'name',
        'slug',
    ];

    public function scholarships(): BelongsToMany
    {
        return $this->belongsToMany(Scholarship::class, 'field_scholarship', 'field_id', 'scholarship_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
