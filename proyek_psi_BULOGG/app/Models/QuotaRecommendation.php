<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotaRecommendation extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'application_id',
        'period',
        'moora_score',
        'requested_quantity_kg',
        'recommended_quota_kg',
        'available_stock_at_calc_kg',
        'is_approved',
    ];

    protected $casts = [
        'moora_score' => 'decimal:4',
        'requested_quantity_kg' => 'decimal:2',
        'recommended_quota_kg' => 'decimal:2',
        'available_stock_at_calc_kg' => 'decimal:2',
        'is_approved' => 'boolean',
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

