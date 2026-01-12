<?php

namespace App\Models;

use App\Traits\OptionModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubjectSubSpecialization extends Model
{
    use OptionModel, SoftDeletes;

    protected $fillable = [
        'subject_id',
        'slug',
        'name',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'subject_id' => 'integer',
    ];

    /**
     * Get the subject that this sub-specialization belongs to.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get sub-specializations grouped by subject slug for dropdowns.
     * Returns format matching the old config structure.
     */
    public static function getGroupedOptions(): array
    {
        $subSpecs = static::active()
            ->ordered()
            ->with('subject:id,slug')
            ->get();
        
        $grouped = [];
        foreach ($subSpecs as $subSpec) {
            if ($subSpec->subject) {
                $subjectSlug = $subSpec->subject->slug;
                if (!isset($grouped[$subjectSlug])) {
                    $grouped[$subjectSlug] = [];
                }
                $grouped[$subjectSlug][$subSpec->slug] = $subSpec->name;
            }
        }
        
        return $grouped;
    }
}













































