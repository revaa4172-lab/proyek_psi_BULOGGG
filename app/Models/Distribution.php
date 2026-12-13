<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distribution extends Model
{
    use HasFactory;

    protected $table = 'distribusi';
    protected $primaryKey = 'id_distribusi';

    protected $fillable = [
        'kode_distribusi',
        'id_pengajuan',
        'id_agen',
        'id_batch',
        'id_petugas',
        'jumlah_kg',
        'tanggal_berangkat',
        'tanggal_distribusi',
        'status',
        'nama_supir',
        'plat_kendaraan',
        'catatan',
        'hmac_hash',
        'status_integritas',
    ];

    protected $casts = [
        'jumlah_kg' => 'decimal:2',
        'tanggal_berangkat' => 'date',
        'tanggal_distribusi' => 'date',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(RiceApplication::class, 'id_pengajuan', 'id_pengajuan');
    }

    public function agen()
    {
        return $this->belongsTo(Agent::class, 'id_agen', 'id_agen');
    }

    public function batchBeras()
    {
        return $this->belongsTo(RiceBatch::class, 'id_batch', 'id_batch');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id_pengguna');
    }

    public function penerimaan()
    {
        return $this->hasOne(Receipt::class, 'id_distribusi', 'id_distribusi');
    }

    public function dokumentasi()
    {
        return $this->hasOne(DokumentasiPesanan::class, 'id_distribusi', 'id_distribusi');
    }

    public function csat()
    {
        return $this->hasOne(CsatQuestionnaire::class, 'id_distribusi', 'id_distribusi');
    }

    public function hitungHmac(): string
    {
        return app(\App\Services\IntegrityService::class)->generateDistributionHmac($this);
    }

    public function isIntegrityValid(): bool
    {
        return app(\App\Services\IntegrityService::class)->verifyDistribution($this);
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

    /**
     * Tentukan apakah pesanan benar-benar telah dikonfirmasi lengkap oleh agen
     * (penerimaan beserta tanggal_terima terisi, dokumentasi foto/video terunggah, dan CSAT terisi).
     */
    public function sudahDikonfirmasiLengkap(): bool
    {
        return (bool) (
            $this->penerimaan
            && !empty($this->penerimaan->tanggal_terima)
            && $this->dokumentasi
            && $this->csat
        );
    }
}
