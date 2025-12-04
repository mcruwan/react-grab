<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonName extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'given_name',
        'family_name',
        'country_code',
        'gender',
        'source',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the country for this name.
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_code', 'code');
    }

    /**
     * Get full name.
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->given_name . ' ' . $this->family_name);
    }

    /**
     * Scope to filter by country code.
     */
    public function scopeByCountry($query, string $countryCode)
    {
        return $query->where('country_code', $countryCode);
    }

    /**
     * Scope to filter by gender.
     */
    public function scopeByGender($query, string $gender)
    {
        return $query->where('gender', $gender);
    }

    /**
     * Scope to filter by source.
     */
    public function scopeBySource($query, string $source)
    {
        return $query->where('source', $source);
    }

    /**
     * Scope to get only active names.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get names suitable for a specific gender.
     * Returns names of the specified gender OR unisex names.
     */
    public function scopeForGender($query, string $gender)
    {
        if ($gender === 'unisex') {
            return $query->where('gender', 'unisex');
        }
        
        return $query->whereIn('gender', [$gender, 'unisex']);
    }

    /**
     * Get a random name for a country and gender.
     */
    public static function getRandomName(string $countryCode, ?string $gender = null): ?self
    {
        $query = static::active()->byCountry($countryCode);
        
        if ($gender && in_array($gender, ['male', 'female'])) {
            $query->forGender($gender);
        }
        
        return $query->inRandomOrder()->first();
    }

    /**
     * Get count of names by country.
     */
    public static function getCountByCountry(): array
    {
        return static::active()
            ->selectRaw('country_code, COUNT(*) as count')
            ->groupBy('country_code')
            ->pluck('count', 'country_code')
            ->toArray();
    }

    /**
     * Get count of names by country and gender.
     */
    public static function getCountByCountryAndGender(string $countryCode): array
    {
        return static::active()
            ->byCountry($countryCode)
            ->selectRaw('gender, COUNT(*) as count')
            ->groupBy('gender')
            ->pluck('count', 'gender')
            ->toArray();
    }

    /**
     * Check if enough names exist for a country.
     */
    public static function hasEnoughNames(string $countryCode, int $minCount = 10): bool
    {
        return static::active()->byCountry($countryCode)->count() >= $minCount;
    }
}

