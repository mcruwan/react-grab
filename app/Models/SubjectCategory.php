<?php

namespace App\Models;

use App\Traits\OptionModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubjectCategory extends Model
{
    use OptionModel, SoftDeletes;

    protected $fillable = [
        'slug',
        'name',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get the subjects that belong to this category.
     */
    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }

    /**
     * Get options grouped by category for dropdowns.
     */
    public static function getOptionsWithSubjects(): array
    {
        $categories = static::active()->ordered()->with(['subjects' => function($query) {
            $query->active()->ordered();
        }])->get();
        
        $options = [];
        foreach ($categories as $category) {
            $options[$category->slug] = $category->subjects->pluck('name', 'slug')->toArray();
        }
        
        return $options;
    }
}
