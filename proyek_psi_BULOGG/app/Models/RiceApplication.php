<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiceApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_number',
        'agent_id',
        'verified_by_user_id',
        'quantity_requested_kg',
        'remaining_stock_kg',
        'needed_date',
        'status',
        'approved_quota_kg',
        'verification_notes',
        'verified_at',
        'rejection_reason',
        'notes',
    ];

    protected $casts = [
        'quantity_requested_kg' => 'decimal:2',
        'remaining_stock_kg' => 'decimal:2',
        'approved_quota_kg' => 'decimal:2',
        'needed_date' => 'date',
        'verified_at' => 'datetime',
    ];

    /**
     * Agent who submitted the application.
     */
    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    /**
     * Officer who verified the application.
     */
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by_user_id');
    }

    /**
     * Distribution resulting from this application.
     */
    public function distribution()
    {
        return $this->hasOne(Distribution::class, 'application_id');
    }

    /**
     * SPK ranking result associated with this application.
     */
    public function rankingResult()
    {
        return $this->hasOne(RankingResult::class, 'application_id');
    }

    /**
     * SPK MOORA quota recommendation for this application.
     */
    public function quotaRecommendation()
    {
        return $this->hasOne(QuotaRecommendation::class, 'application_id');
    }

    // Status helpers
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isVerified(): bool
    {
        return $this->status === 'verified';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Indonesian status label matching SRS and mockups.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu Verifikasi',
            'verified' => 'Diverifikasi',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    /**
     * Badge CSS class matching design mockups.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'pending' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            'verified' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            'approved' => 'bg-success-subtle text-success border border-success-subtle',
            'rejected' => 'bg-danger-subtle text-danger border border-danger-subtle',
            default => 'bg-secondary-subtle text-secondary',
        };
    }
}

