<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    use HasFactory;

    protected $table = 'criteria';

    protected $fillable = [
        'code',
        'name',
        'type',
        'importance_rank',
        'weight_roc',
        'description',
    ];

    protected $casts = [
        'importance_rank' => 'integer',
        'weight_roc' => 'decimal:4',
    ];

    /**
     * Values associated with this criterion across agents.
     */
    public function agentValues()
    {
        return $this->hasMany(AgentCriteriaValue::class, 'criterion_id');
    }

    /**
     * Check if criterion is Benefit.
     */
    public function isBenefit(): bool
    {
        return $this->type === 'benefit';
    }

    /**
     * Check if criterion is Cost.
     */
    public function isCost(): bool
    {
        return $this->type === 'cost';
    }
}

