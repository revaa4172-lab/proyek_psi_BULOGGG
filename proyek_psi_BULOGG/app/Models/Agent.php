<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agent_code',
        'store_name',
        'owner_name',
        'address',
        'phone_number',
        'distance_to_warehouse_km',
        'customer_coverage_count',
        'status',
    ];

    protected $casts = [
        'distance_to_warehouse_km' => 'decimal:2',
    ];

    /**
     * Relationship with user account.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Rice applications submitted by this agent.
     */
    public function applications()
    {
        return $this->hasMany(RiceApplication::class, 'agent_id');
    }

    /**
     * Criteria assessment values for ROC/MOORA.
     */
    public function criteriaValues()
    {
        return $this->hasMany(AgentCriteriaValue::class, 'agent_id');
    }

    /**
     * Ranking results.
     */
    public function rankingResults()
    {
        return $this->hasMany(RankingResult::class, 'agent_id');
    }

    /**
     * Quota recommendations.
     */
    public function quotaRecommendations()
    {
        return $this->hasMany(QuotaRecommendation::class, 'agent_id');
    }

    /**
     * Distributions delivered to this agent.
     */
    public function distributions()
    {
        return $this->hasMany(Distribution::class, 'agent_id');
    }

    /**
     * Receipts confirmed by this agent.
     */
    public function receipts()
    {
        return $this->hasMany(Receipt::class, 'agent_id');
    }

    /**
     * CSAT survey responses submitted by this agent.
     */
    public function csatResponses()
    {
        return $this->hasMany(CsatQuestionnaire::class, 'agent_id');
    }
}
