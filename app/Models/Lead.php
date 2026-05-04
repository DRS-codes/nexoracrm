<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'owner_id',
        'source_id',
        'first_name',
        'last_name',
        'company_name',
        'email',
        'phone',
        'title',
        'website',
        'industry',
        'company_size',
        'budget',
        'score',
        'status',
        'notes',
        'metadata',
        'converted_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'budget' => 'decimal:2',
        'company_size' => 'integer',
        'score' => 'integer',
        'converted_at' => 'datetime',
    ];

    public function source(){
        return $this->belongsTo(LeadSource::class, 'source_id');
    }
    public function owner(){
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function activities(){
        return $this->hasMany(Activity::class);
    }

    public function deals(){
        return $this->hasMany(Deal::class);
    }
}
