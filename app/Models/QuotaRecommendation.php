<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotaRecommendation extends Model
{
    use HasFactory;

    protected $table = 'rekomendasi_kuota';
    protected $primaryKey = 'id_rekomendasi';

    protected $fillable = [
        'id_agen',
        'id_pengajuan',
        'periode',
        'skor_moora',
        'skor_geser',
        'proporsi_alokasi',
        'kebutuhan_diajukan_kg',
        'rekomendasi_kuota_kg',
        'stok_tersedia_saat_hitung_kg',
        'status_persetujuan',
    ];

    protected $casts = [
        'skor_moora' => 'decimal:4',
        'skor_geser' => 'decimal:4',
        'proporsi_alokasi' => 'decimal:6',
        'kebutuhan_diajukan_kg' => 'decimal:2',
        'rekomendasi_kuota_kg' => 'decimal:2',
        'stok_tersedia_saat_hitung_kg' => 'decimal:2',
    ];

    public function agen()
    {
        return $this->belongsTo(Agent::class, 'id_agen', 'id_agen');
    }

    public function pengajuan()
    {
        return $this->belongsTo(RiceApplication::class, 'id_pengajuan', 'id_pengajuan');
    }
}
