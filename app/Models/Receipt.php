<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    use HasFactory;

    protected $table = 'penerimaan';
    protected $primaryKey = 'id_penerimaan';

    protected $fillable = [
        'id_distribusi',
        'id_agen',
        'id_pengonfirmasi',
        'tanggal_terima',
        'jumlah_diterima',
        'status',
        'catatan',
        'hmac_hash',
        'status_integritas',
    ];

    protected $casts = [
        'jumlah_diterima' => 'decimal:2',
        'tanggal_terima' => 'datetime',
    ];

    public function distribusi()
    {
        return $this->belongsTo(Distribution::class, 'id_distribusi', 'id_distribusi');
    }

    public function agen()
    {
        return $this->belongsTo(Agent::class, 'id_agen', 'id_agen');
    }

    public function pengonfirmasi()
    {
        return $this->belongsTo(User::class, 'id_pengonfirmasi', 'id_pengguna');
    }

    public function hitungHmac(): string
    {
        return app(\App\Services\IntegrityService::class)->generateReceiptHmac($this);
    }

    public function isIntegrityValid(): bool
    {
        return app(\App\Services\IntegrityService::class)->verifyReceipt($this);
    }

    public function tandatanganiRecord(): void
    {
        $this->hmac_hash = $this->hitungHmac();
        $this->status_integritas = 'Valid';
    }

    public function getLabelIntegritasAttribute(): string
    {
        return $this->isIntegrityValid() ? 'Valid' : 'Tidak valid (diduga berubah)';
    }
}
