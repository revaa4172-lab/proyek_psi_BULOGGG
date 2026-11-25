<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiceApplication extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_beras';
    protected $primaryKey = 'id_pengajuan';

    protected $fillable = [
        'nomor_pengajuan',
        'id_agen',
        'id_verifikator',
        'jumlah_kebutuhan_kg',
        'stok_tersisa',
        'tanggal_dibutuhkan',
        'periode',
        'status',
        'kuota_disetujui',
        'catatan_verifikasi',
        'waktu_verifikasi',
        'alasan_penolakan',
        'catatan_agen',
    ];

    protected $casts = [
        'jumlah_kebutuhan_kg' => 'decimal:2',
        'stok_tersisa' => 'decimal:2',
        'kuota_disetujui' => 'decimal:2',
        'tanggal_dibutuhkan' => 'date',
        'waktu_verifikasi' => 'datetime',
    ];

    public function agen()
    {
        return $this->belongsTo(Agent::class, 'id_agen', 'id_agen');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'id_verifikator', 'id_pengguna');
    }

    public function distribusi()
    {
        return $this->hasMany(Distribution::class, 'id_pengajuan', 'id_pengajuan');
    }

    public function hasilRanking()
    {
        return $this->hasOne(RankingResult::class, 'id_pengajuan', 'id_pengajuan');
    }

    public function rekomendasiKuota()
    {
        return $this->hasOne(QuotaRecommendation::class, 'id_pengajuan', 'id_pengajuan');
    }

    public function isDiajukan(): bool
    {
        return $this->status === 'Diajukan';
    }

    public function isDiverifikasi(): bool
    {
        return $this->status === 'Diverifikasi';
    }

    public function isDisetujui(): bool
    {
        return $this->status === 'Disetujui';
    }

    public function isDitolak(): bool
    {
        return $this->status === 'Ditolak';
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Diajukan' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            'Diverifikasi' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            'Disetujui' => 'bg-success-subtle text-success border border-success-subtle',
            'Ditolak' => 'bg-danger-subtle text-danger border border-danger-subtle',
            default => 'bg-secondary-subtle text-secondary',
        };
    }
}
