<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RankingResult extends Model
{
    use HasFactory;

    protected $table = 'hasil_ranking';
    protected $primaryKey = 'id_ranking';

    protected $fillable = [
        'id_agen',
        'id_pengajuan',
        'periode',
        'skor_akhir',
        'peringkat',
        'tingkat_prioritas',
        'waktu_hitung',
    ];

    protected $casts = [
        'skor_akhir' => 'decimal:4',
        'peringkat' => 'integer',
        'waktu_hitung' => 'datetime',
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
