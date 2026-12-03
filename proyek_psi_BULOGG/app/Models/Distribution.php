<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'distribution_code',
        'application_id',
        'agent_id',
        'rice_batch_id',
        'created_by_user_id',
        'quantity_kg',
        'departure_date',
        'distribution_date',
        'status',
        'driver_name',
        'vehicle_plate_number',
        'notes',
        'hmac_hash',
    ];

    protected $casts = [
        'quantity_kg' => 'decimal:2',
        'departure_date' => 'date',
        'distribution_date' => 'date',
    ];

    /**
     * Application related to this distribution.
     */
    public function application()
    {
        return $this->belongsTo(RiceApplication::class, 'application_id');
    }

    /**
     * Destination agent.
     */
    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    /**
     * Rice batch source.
     */
    public function riceBatch()
    {
        return $this->belongsTo(RiceBatch::class, 'rice_batch_id');
    }

    /**
     * Alias for riceBatch to maintain compatibility.
     */
    public function batch()
    {
        return $this->belongsTo(RiceBatch::class, 'rice_batch_id');
    }

    /**
     * Officer who recorded the distribution.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * Receipt confirmation from agent.
     */
    public function receipt()
    {
        return $this->hasOne(Receipt::class, 'distribution_id');
    }

    /**
     * Calculate HMAC-SHA256 signature for data integrity.
     */
    public function calculateHmac(): string
    {
        return app(\App\Services\IntegrityService::class)->generateDistributionHmac($this);
    }

    /**
     * Verify data integrity using HMAC-SHA256.
     */
    public function isIntegrityValid(): bool
    {
        return app(\App\Services\IntegrityService::class)->verifyDistribution($this);
    }

    /**
     * Auto-sign the distribution record before saving.
     */
    public function signRecord(): void
    {
        $this->hmac_hash = $this->calculateHmac();
    }
}

