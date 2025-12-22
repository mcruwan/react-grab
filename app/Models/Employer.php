<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'website_url',
        'organization_size',
        'main_industry',
        'country',
        'notes',
        'status',
        'source_recruitment_method',
    ];

    /**
     * Get all contacts for this employer.
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(EmployerContact::class);
    }

    /**
     * Get active contacts only.
     */
    public function activeContacts(): HasMany
    {
        return $this->contacts()->where('status', 'active');
    }

    /**
     * Get the organization size label.
     */
    public function getSizeLabelAttribute(): ?string
    {
        if (!$this->organization_size) {
            return null;
        }
        return config("employer_options.sizes.{$this->organization_size}", $this->organization_size);
    }

    /**
     * Get the main industry label.
     */
    public function getMainIndustryLabelAttribute(): ?string
    {
        if (!$this->main_industry) {
            return null;
        }
        return config("employer_options.industries.{$this->main_industry}", $this->main_industry);
    }

    /**
     * Get the country label.
     */
    public function getCountryLabelAttribute(): ?string
    {
        if (!$this->country) {
            return null;
        }
        return config("academic_options.countries.{$this->country}", $this->country);
    }

    /**
     * Scope: Active employers only.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: Search by name.
     */
    public function scopeSearch($query, ?string $search)
    {
        if (!$search) {
            return $query;
        }
        return $query->where('name', 'like', "%{$search}%");
    }
}
