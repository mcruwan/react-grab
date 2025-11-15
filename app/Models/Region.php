<?php

namespace App\Models;

use App\Traits\OptionModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Region extends Model
{
    use OptionModel, SoftDeletes;

    protected $fillable = [
        'parent_id',
        'slug',
        'name',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'parent_id' => 'integer',
    ];

    /**
     * Get the parent region (main region).
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'parent_id');
    }

    /**
     * Get the child regions (sub-regions).
     */
    public function children(): HasMany
    {
        return $this->hasMany(Region::class, 'parent_id');
    }

    /**
     * Get only main regions (no parent).
     */
    public function scopeMainRegions($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Get options grouped by parent for hierarchical display.
     */
    public static function getHierarchicalOptions(): array
    {
        $mainRegions = static::active()->mainRegions()->ordered()->get();
        
        $options = [];
        foreach ($mainRegions as $main) {
            $options[$main->slug] = [
                'name' => $main->name,
                'children' => $main->children()->active()->ordered()->pluck('name', 'slug')->toArray()
            ];
        }
        
        return $options;
    }
}
