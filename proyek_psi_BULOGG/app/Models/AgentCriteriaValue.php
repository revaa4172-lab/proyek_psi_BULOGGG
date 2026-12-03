<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentCriteriaValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'criterion_id',
        'value',
        'period',
    ];

    protected $casts = [
        'value' => 'decimal:2',
    ];

    /**
     * Agent being evaluated.
     */
    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    /**
     * Criterion evaluated.
     */
    public function criterion()
    {
        return $this->belongsTo(Criterion::class, 'criterion_id');
    }
}

