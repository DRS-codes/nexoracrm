<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    protected $fillable = [
        'lead_id',
        'owner_id',
        'stage_id',
        'title',
        'value',
        'probability',
        'status',
        'expected_close_date',
        'closed_at',
        'lost_reason',
        'metadata',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'probability'=> 'integer',
        'expected_close_date' => 'date',
        'closed_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function lead(){
        return $this->belongsTo(Lead::class, 'lead_id');
    }
    public function owner(){
        return $this->belongsTo(User::class, 'owner_id');
    }
    public function stage(){
        return $this->belongsTo(PipelineStage::class, 'stage_id');
    }

    public function activities(){
        return $this->hasMany(Activity::class);
    }
}
