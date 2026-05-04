<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadScoreLog extends Model
{
    protected $fillable = [
        'lead_id',
        'rule_id',
        'points',
        'reason',
    ];

    protected $casts =[
        'points' => 'integer',
    ];

    public function lead(){
        return $this->belongsTo(Lead::class, 'lead_id');
    }
    public function rule(){
        return $this->belongsTo(LeadScoreRule::class, 'rule_id');
    }
}
