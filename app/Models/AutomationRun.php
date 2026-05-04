<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomationRun extends Model
{
    protected $fillable = [
        'automation_rule_id',
        'lead_id',
        'deal_id',
        'status',
        'error_message',
        'executed_at',
    ];

    protected $casts = [
        'executed_at' => 'datetime',
    ];

    public function rule(){
        return $this->belongsTo(AutomationRule::class, 'automation_rule_id');
    }
    public function lead(){
        return $this->belongsTo(Lead::class, 'lead_id');
    }
    public function deal(){
        return $this->belongsTo(Deal::class, 'deal_id');
    }
}
