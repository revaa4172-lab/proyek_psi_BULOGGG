<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HakAkses extends Model
{
    use HasFactory;

    protected $table = 'hak_akses';
    protected $primaryKey = 'id_hak_akses';

    protected $fillable = [
        'kode_hak_akses',
        'nama_modul',
        'grup_modul',
        'deskripsi',
    ];

    public function peran()
    {
        return $this->belongsToMany(
            Peran::class,
            'peran_hak_akses',
            'id_hak_akses',
            'id_peran',
            'id_hak_akses',
            'id_peran'
        )->withTimestamps();
    }
}

