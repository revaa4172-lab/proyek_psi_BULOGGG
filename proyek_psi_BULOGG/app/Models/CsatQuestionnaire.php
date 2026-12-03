<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CsatQuestionnaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_id',
        'agent_id',
        'score_timeliness',
        'score_quantity_accuracy',
        'score_quality',
        'score_service',
        'total_score',
        'comments',
        'filled_at',
    ];

    protected $casts = [
        'score_timeliness' => 'integer',
        'score_quantity_accuracy' => 'integer',
        'score_quality' => 'integer',
        'score_service' => 'integer',
        'total_score' => 'decimal:2',
        'filled_at' => 'datetime',
    ];

    /**
     * Associated receipt.
     */
    public function receipt()
    {
        return $this->belongsTo(Receipt::class, 'receipt_id');
    }

    /**
     * Agent respondent.
     */
    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    /**
     * Compute average score from 4 dimensions.
     */
    public static function calculateAverage(int $timeliness, int $quantity, int $quality, int $service): float
    {
        return round(($timeliness + $quantity + $quality + $service) / 4, 2);
    }
}

