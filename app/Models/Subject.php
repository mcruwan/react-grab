<?php

namespace App\Models;

use App\Traits\OptionModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use OptionModel, SoftDeletes;

    protected $fillable = [
        'subject_category_id',
        'slug',
        'name',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'subject_category_id' => 'integer',
    ];

    /**
     * Get the category that this subject belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(SubjectCategory::class, 'subject_category_id');
    }

    /**
     * Get the sub-specializations for this subject.
     */
    public function subSpecializations(): HasMany
    {
        return $this->hasMany(SubjectSubSpecialization::class);
    }
}
