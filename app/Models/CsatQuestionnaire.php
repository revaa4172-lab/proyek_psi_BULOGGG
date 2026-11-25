<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CsatQuestionnaire extends Model
{
    use HasFactory;

    protected $table = 'kuesioner_csat';
    protected $primaryKey = 'id_csat';

    protected $fillable = [
        'id_distribusi',
        'id_agen',
        'skor_ketepatan_waktu',
        'skor_kesesuaian_jumlah',
        'skor_kondisi_beras',
        'skor_kemudahan',
        'skor_rata_rata',
        'ulasan',
        'tanggal_isi',
    ];

    protected $casts = [
        'skor_ketepatan_waktu' => 'integer',
        'skor_kesesuaian_jumlah' => 'integer',
        'skor_kondisi_beras' => 'integer',
        'skor_kemudahan' => 'integer',
        'skor_rata_rata' => 'decimal:2',
        'tanggal_isi' => 'datetime',
    ];

    public function distribusi()
    {
        return $this->belongsTo(Distribution::class, 'id_distribusi', 'id_distribusi');
    }

    public function agen()
    {
        return $this->belongsTo(Agent::class, 'id_agen', 'id_agen');
    }

    public function dokumentasi()
    {
        return $this->hasOne(DokumentasiPesanan::class, 'id_distribusi', 'id_distribusi');
    }

    public static function hitungRataRata(int $waktu, int $jumlah, int $kondisi, int $kemudahan): float
    {
        return round(($waktu + $jumlah + $kondisi + $kemudahan) / 4, 2);
    }
}
