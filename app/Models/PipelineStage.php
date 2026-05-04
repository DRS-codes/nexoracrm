<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Deal;

class PipelineStage extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'sort_order',
        'is_won',
        'is_lost',
    ];

    protected $casts = [
        'is_won' => 'boolean',
        'is_lost' => 'boolean',
    ];

    public function deals()
{
    return $this->hasMany(Deal::class, 'stage_id');
}
}
