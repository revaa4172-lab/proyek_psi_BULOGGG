<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peran extends Model
{
    use HasFactory;

    protected $table = 'peran';
    protected $primaryKey = 'id_peran';

    protected $fillable = [
        'kode_peran',
        'nama_peran',
        'deskripsi',
        'status',
    ];

    public function pengguna()
    {
        return $this->hasMany(User::class, 'id_peran', 'id_peran');
    }

    public function hakAkses()
    {
        return $this->belongsToMany(
            HakAkses::class,
            'peran_hak_akses',
            'id_peran',
            'id_hak_akses',
            'id_peran',
            'id_hak_akses'
        )->withTimestamps();
    }

    public function memilikiHakAkses(string $kodeHakAkses): bool
    {
        if ($this->status !== 'Aktif') {
            return false;
        }

        return $this->hakAkses()->where('kode_hak_akses', $kodeHakAkses)->exists();
    }
}

