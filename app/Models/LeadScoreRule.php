<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadScoreRule extends Model
{
    protected $fillable = [
        'name',
        'field_name',
        'operator',
        'compare_value',
        'points',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
