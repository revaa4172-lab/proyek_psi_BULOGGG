<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    protected $table = 'agen';
    protected $primaryKey = 'id_agen';

    protected $fillable = [
        'id_pengguna',
        'kode_agen',
        'nama_toko',
        'nama_pemilik',
        'alamat',
        'kecamatan',
        'nomor_telepon',
        'jarak_ke_gudang_km',
        'jumlah_pelanggan',
        'status',
    ];

    protected $casts = [
        'jarak_ke_gudang_km' => 'decimal:2',
        'jumlah_pelanggan' => 'integer',
    ];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'id_pengguna', 'id_pengguna');
    }

    public function pengajuan()
    {
        return $this->hasMany(RiceApplication::class, 'id_agen', 'id_agen');
    }

    public function nilaiKriteria()
    {
        return $this->hasMany(AgentCriteriaValue::class, 'id_agen', 'id_agen');
    }

    public function hasilRanking()
    {
        return $this->hasMany(RankingResult::class, 'id_agen', 'id_agen');
    }

    public function rekomendasiKuota()
    {
        return $this->hasMany(QuotaRecommendation::class, 'id_agen', 'id_agen');
    }

    public function distribusi()
    {
        return $this->hasMany(Distribution::class, 'id_agen', 'id_agen');
    }

    public function penerimaan()
    {
        return $this->hasMany(Receipt::class, 'id_agen', 'id_agen');
    }

    public function dokumentasiPesanan()
    {
        return $this->hasMany(DokumentasiPesanan::class, 'id_agen', 'id_agen');
    }

    public function kuesionerCsat()
    {
        return $this->hasMany(CsatQuestionnaire::class, 'id_agen', 'id_agen');
    }
}
