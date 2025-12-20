<?php

namespace App\Models;

use App\Traits\OptionModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployerContactStatus extends Model
{
    use OptionModel, SoftDeletes;

    protected $table = 'employer_contact_statuses';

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
