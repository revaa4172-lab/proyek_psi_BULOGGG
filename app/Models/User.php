<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'id_peran',
        'nama_lengkap',
        'username',
        'email',
        'kata_sandi',
        'peran',
        'status',
    ];

    protected $hidden = [
        'kata_sandi',
        'token_ingat',
    ];

    protected $casts = [
        'email_terverifikasi_pada' => 'datetime',
    ];

    /**
     * Cache daftar kode hak akses untuk request saat ini.
     *
     * @var array<int, string>|null
     */
    protected ?array $daftarHakAksesCache = null;

    /**
     * Override kolom password autentikasi Laravel.
     */
    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }

    /**
     * Override kolom remember_token autentikasi Laravel.
     */
    public function getRememberTokenName()
    {
        return 'token_ingat';
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'Admin';
    }

    public function isAgent(): bool
    {
        return $this->peran === 'Agen';
    }

    public function isAktif(): bool
    {
        return $this->status === 'Aktif';
    }

    public function peranRelasi()
    {
        return $this->belongsTo(Peran::class, 'id_peran', 'id_peran');
    }

    /**
     * Periksa apakah pengguna memiliki kode hak akses tertentu dari database RBAC.
     */
    public function memilikiHakAkses(string $kodeHakAkses): bool
    {
        if (!$this->isAktif()) {
            return false;
        }

        if ($this->daftarHakAksesCache === null) {
            $peran = $this->peranRelasi()->with('hakAkses')->first();
            if (!$peran || $peran->status !== 'Aktif') {
                $this->daftarHakAksesCache = [];
            } else {
                $this->daftarHakAksesCache = $peran->hakAkses
                    ->pluck('kode_hak_akses')
                    ->toArray();
            }
        }

        return in_array($kodeHakAkses, $this->daftarHakAksesCache, true);
    }

    public function resetCacheHakAkses(): void
    {
        $this->daftarHakAksesCache = null;
    }

    public function agen()
    {
        return $this->hasOne(Agent::class, 'id_pengguna', 'id_pengguna');
    }

    public function pengajuanDiverifikasi()
    {
        return $this->hasMany(RiceApplication::class, 'id_verifikator', 'id_pengguna');
    }

    public function distribusiDicatat()
    {
        return $this->hasMany(Distribution::class, 'id_petugas', 'id_pengguna');
    }

    public function penerimaanDikonfirmasi()
    {
        return $this->hasMany(Receipt::class, 'id_pengonfirmasi', 'id_pengguna');
    }

    public function logAkses()
    {
        return $this->hasMany(LogAkses::class, 'id_pengguna', 'id_pengguna');
    }
}
