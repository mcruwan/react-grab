<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class EmployerContact extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employer_id',
        'given_name',
        'family_name',
        'email',
        'role_category', // QS Survey Page 2 - respondent's role category
        'linkedin_url',
        'country',
        'state_province',
        'gender',
        'highest_education',
        'graduated_from_university_id',
        'masters_graduation_timing',
        'manages_staff',
        'hiring_decision_levels',
        'recruitment_regions',
        'graduate_business_programs',
        'preferred_disciplines',
        'engineering_specializations',
        'performing_arts_fields',
        'art_design_fields',
        'computer_science_specializations',
        'business_admin_fields',
        'additional_universities_text', // Page 11: open-ended text for universities not in list
        'hiring_functions',
        'occupational_categories',
        'values_international_experience',
        'contact_preferences',
        'status',
        'consent_status',
        'notes',
        'source_recruitment_method',
        // QS Survey Response Fields (added for complete survey alignment)
        'primary_recruitment_university_id',
        'skills_importance_ratings',
        'domestic_university_votes',
        'international_university_votes',
        'business_school_votes',
        'regional_business_school_votes',
        'skills_satisfaction_domestic',
        'skills_satisfaction_primary',
        'online_mba_programs_text',
        'executive_mba_programs_text',
        'occupation_skills_selected',
        'occupation_skills_satisfaction',
    ];

    protected $casts = [
        'manages_staff' => 'boolean',
        'hiring_decision_levels' => 'array',
        'recruitment_regions' => 'array',
        'graduate_business_programs' => 'array',
        'preferred_disciplines' => 'array',
        'engineering_specializations' => 'array',
        'performing_arts_fields' => 'array',
        'art_design_fields' => 'array',
        'computer_science_specializations' => 'array',
        'business_admin_fields' => 'array',
        'hiring_functions' => 'array',
        'occupational_categories' => 'array',
        'values_international_experience' => 'boolean',
        'contact_preferences' => 'array',
        // QS Survey Response Field Casts
        'skills_importance_ratings' => 'array',
        'domestic_university_votes' => 'array',
        'international_university_votes' => 'array',
        'business_school_votes' => 'array',
        'regional_business_school_votes' => 'array',
        'skills_satisfaction_domestic' => 'array',
        'skills_satisfaction_primary' => 'array',
        'occupation_skills_selected' => 'array',
        'occupation_skills_satisfaction' => 'array',
    ];

    /**
     * Get the employer this contact belongs to.
     */
    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    /**
     * Get the university this contact graduated from.
     */
    public function graduatedFromUniversity(): BelongsTo
    {
        return $this->belongsTo(University::class, 'graduated_from_university_id');
    }

    /**
     * Get the primary recruitment university (university most actively recruited from).
     */
    public function primaryRecruitmentUniversity(): BelongsTo
    {
        return $this->belongsTo(University::class, 'primary_recruitment_university_id');
    }

    /**
     * Get all email addresses for this contact.
     */
    public function emails(): HasMany
    {
        return $this->hasMany(EmployerContactEmail::class);
    }

    /**
     * Get survey participations (polymorphic).
     */
    public function qsSurveyParticipations(): MorphMany
    {
        return $this->morphMany(QsSurveyParticipation::class, 'participant');
    }

    /**
     * Alias for qsSurveyParticipations() for easier query access.
     */
    public function participations(): MorphMany
    {
        return $this->qsSurveyParticipations();
    }

    /**
     * Get full name.
     */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->given_name} {$this->family_name}");
    }

    /**
     * Get primary email (first active email or denormalized email field).
     */
    public function getPrimaryEmailAttribute(): ?string
    {
        $activeEmail = $this->emails()->where('status', 'active')->first();
        return $activeEmail?->email ?? $this->email;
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
     * Scope: Active contacts.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: Search by name or email.
     */
    public function scopeSearch($query, ?string $search)
    {
        if (!$search) {
            return $query;
        }
        return $query->where(function ($q) use ($search) {
            $q->where('given_name', 'like', "%{$search}%")
              ->orWhere('family_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }
}
