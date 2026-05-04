<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'lead_id',
        'deal_id',
        'user_id',
        'type',
        'subject',
        'description',
        'status',
        'due_at',
        'completed_at',
    ];

    protected $casts = [
        'due_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function lead(){
        return $this->belongsTo(Lead::class, 'lead_id');
    }
    public function deal(){
        return $this->belongsTo(Deal::class, 'deal_id');
    }
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
