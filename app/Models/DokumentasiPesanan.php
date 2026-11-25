<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumentasiPesanan extends Model
{
    use HasFactory;

    protected $table = 'dokumentasi_pesanan';
    protected $primaryKey = 'id_dokumentasi';

    protected $fillable = [
        'id_distribusi',
        'id_agen',
        'file_bukti',
        'tipe_media',
        'keterangan_dokumentasi',
        'waktu_upload',
    ];

    protected $casts = [
        'waktu_upload' => 'datetime',
    ];

    public function distribusi()
    {
        return $this->belongsTo(Distribution::class, 'id_distribusi', 'id_distribusi');
    }

    public function agen()
    {
        return $this->belongsTo(Agent::class, 'id_agen', 'id_agen');
    }

    public function getUrlBuktiAttribute(): string
    {
        return asset('storage/' . ltrim($this->file_bukti, '/'));
    }

    public function getPathFisikAttribute(): string
    {
        return storage_path('app/public/' . ltrim($this->file_bukti, '/'));
    }
}

