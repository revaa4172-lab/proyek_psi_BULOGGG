<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RankingResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'application_id',
        'period',
        'final_score',
        'rank_position',
        'priority_level',
        'calculated_at',
    ];

    protected $casts = [
        'final_score' => 'decimal:4',
        'rank_position' => 'integer',
        'calculated_at' => 'datetime',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    public function application()
    {
        return $this->belongsTo(RiceApplication::class, 'application_id');
    }
}

