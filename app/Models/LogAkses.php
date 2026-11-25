<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAkses extends Model
{
    use HasFactory;

    protected $table = 'log_akses';
    protected $primaryKey = 'id_log';

    protected $fillable = [
        'id_pengguna',
        'username',
        'peran_pengguna',
        'url_tujuan',
        'metode_http',
        'kode_hak_akses',
        'kode_status_http',
        'status_akses',
        'keterangan',
        'alamat_ip',
        'user_agent',
        'waktu_akses',
    ];

    protected $casts = [
        'waktu_akses' => 'datetime',
        'kode_status_http' => 'integer',
    ];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'id_pengguna', 'id_pengguna');
    }
}

