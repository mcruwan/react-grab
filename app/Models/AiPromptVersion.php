<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiPromptVersion extends Model
{
    use HasFactory;

    const UPDATED_AT = null; // Only use created_at

    protected $fillable = [
        'ai_prompt_id',
        'version_number',
        'default_model_id',
        'system_message',
        'user_prompt',
        'variables',
        'changed_by',
        'change_notes',
    ];

    protected $casts = [
        'variables' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Get the prompt that owns this version.
     */
    public function prompt()
    {
        return $this->belongsTo(AiPrompt::class, 'ai_prompt_id');
    }

    /**
     * Get a human-readable relative time for the version.
     */
    public function getRelativeTimeAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get the user who changed this version.
     */
    public function getChangedByNameAttribute(): string
    {
        return $this->changed_by ?? 'System';
    }
}
