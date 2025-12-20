<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployerContactEmail extends Model
{
    use HasFactory;

    protected $fillable = [
        'employer_contact_id',
        'email',
        'status',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    /**
     * Get the contact this email belongs to.
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(EmployerContact::class, 'employer_contact_id');
    }

    /**
     * Scope: Active emails.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
