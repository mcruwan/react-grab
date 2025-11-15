<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait OptionModel
{
    /**
     * Scope a query to only include active options.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to order by sort order.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Get options as key-value array for dropdowns.
     */
    public static function getOptions(): array
    {
        return static::active()
            ->ordered()
            ->pluck('name', static::hasSlug() ? 'slug' : 'code')
            ->toArray();
    }

    /**
     * Check if model uses slug or code.
     */
    protected static function hasSlug(): bool
    {
        return in_array('slug', (new static)->getFillable());
    }
}

