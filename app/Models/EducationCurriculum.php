<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EducationCurriculum extends Model
{
    protected $fillable = [
        'code',
        'name_ar',
        'name_en',
        'country_code',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function studentProfiles(): HasMany
    {
        return $this->hasMany(StudentLearningProfile::class, 'education_curriculum_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name_ar');
    }

    public function displayName(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        if (str_starts_with((string) $locale, 'en') && filled($this->name_en)) {
            return (string) $this->name_en;
        }

        return (string) $this->name_ar;
    }
}
