<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'distribution_id',
        'agent_id',
        'confirmed_by_user_id',
        'received_date',
        'received_quantity_kg',
        'status',
        'notes',
        'receipt_proof_image',
        'hmac_hash',
    ];

    protected $casts = [
        'received_quantity_kg' => 'decimal:2',
        'received_date' => 'datetime',
    ];

    /**
     * Associated distribution record.
     */
    public function distribution()
    {
        return $this->belongsTo(Distribution::class, 'distribution_id');
    }

    /**
     * Receiving agent.
     */
    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    /**
     * Agent user who confirmed the receipt.
     */
    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by_user_id');
    }

    /**
     * CSAT survey feedback for this receipt.
     */
    public function csat()
    {
        return $this->hasOne(CsatQuestionnaire::class, 'receipt_id');
    }

    /**
     * Calculate HMAC-SHA256 signature for receipt.
     */
    public function calculateHmac(): string
    {
        return app(\App\Services\IntegrityService::class)->generateReceiptHmac($this);
    }

    /**
     * Verify data integrity of receipt.
     */
    public function isIntegrityValid(): bool
    {
        return app(\App\Services\IntegrityService::class)->verifyReceipt($this);
    }

    /**
     * Auto-sign receipt with HMAC.
     */
    public function signRecord(): void
    {
        $this->hmac_hash = $this->calculateHmac();
    }
}
