<?php

namespace App\Models;

use App\Traits\OptionModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Role Category Model
 * 
 * Represents the role categories for employer contacts in the QS Employer Survey.
 * Discovered from QS Survey Page 2 - "Please select the category that best reflects your role"
 * 
 * Options:
 * - C-level (eg. CEO, CFO, CTO, COO, etc)
 * - Director
 * - Human Resources / Recruitment
 * - Manager
 * - Consultant / Advisor
 * - Analyst / Specialist
 * - Administrator / Coordinator
 */
class RoleCategory extends Model
{
    use OptionModel, SoftDeletes;

    protected $fillable = [
        'slug',
        'name',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}

