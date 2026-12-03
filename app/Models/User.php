<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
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

    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }

    public function getRememberTokenName()
    {
        return 'token_ingat';
    }

    public function isAdmin(): bool
    {
        return strtolower((string) $this->peran) === 'admin';
    }

    public function isAgent(): bool
    {
        return strtolower((string) $this->peran) === 'agen';
    }

    public function isAktif(): bool
    {
        return strtolower((string) $this->status) === 'aktif';
    }

    public function peranRelasi()
    {
        return $this->belongsTo(Peran::class, 'id_peran', 'id_peran');
    }

    /**
     * Muat daftar kode hak akses aktif milik pengguna langsung dari tabel peran_hak_akses di database.
     *
     * @return array<int, string>
     */
    public function daftarHakAkses(bool $fresh = false): array
    {
        if (!$this->isAktif()) {
            return [];
        }

        if ($fresh || $this->daftarHakAksesCache === null) {
            $peranRow = null;

            if (!empty($this->id_peran)) {
                $peranRow = DB::table('peran')
                    ->where('id_peran', $this->id_peran)
                    ->first();
            }

            // Fallback aman jika id_peran belum terisi pada akun lama
            if (!$peranRow && !empty($this->peran)) {
                $peranRow = DB::table('peran')
                    ->whereRaw('LOWER(nama_peran) = ?', [strtolower((string) $this->peran)])
                    ->orWhereRaw('LOWER(kode_peran) = ?', [strtolower((string) $this->peran)])
                    ->first();
            }

            if (!$peranRow || strtolower((string) $peranRow->status) !== 'aktif') {
                $this->daftarHakAksesCache = [];
            } else {
                $this->daftarHakAksesCache = DB::table('peran_hak_akses')
                    ->join('hak_akses', 'hak_akses.id_hak_akses', '=', 'peran_hak_akses.id_hak_akses')
                    ->where('peran_hak_akses.id_peran', $peranRow->id_peran)
                    ->pluck('hak_akses.kode_hak_akses')
                    ->map(fn ($kode) => trim((string) $kode))
                    ->filter()
                    ->unique()
                    ->values()
                    ->toArray();
            }
        }

        return $this->daftarHakAksesCache;
    }

    /**
     * Periksa apakah pengguna memiliki kode hak akses tertentu dari database RBAC.
     * Mendukung pengecekan OR dengan pemisah '|' (misal: 'admin.spk_roc|admin.spk_moora').
     */
    public function memilikiHakAkses(string $kodeHakAkses, bool $fresh = false): bool
    {
        if (!$this->isAktif()) {
            return false;
        }

        $daftar = $this->daftarHakAkses($fresh);
        $kandidat = array_filter(array_map('trim', explode('|', $kodeHakAkses)));

        foreach ($kandidat as $kode) {
            if (in_array($kode, $daftar, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Periksa apakah pengguna memiliki salah satu hak akses dalam daftar.
     */
    public function memilikiSalahSatuHakAkses(array $daftarKode): bool
    {
        foreach ($daftarKode as $kode) {
            if ($this->memilikiHakAkses($kode)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Tentukan nama route halaman awal yang benar-benar diizinkan untuk pengguna ini.
     */
    public function routeTujuanUtama(): string
    {
        $petaRoute = [
            'admin.dashboard' => 'admin.dashboard',
            'agen.dashboard' => 'agent.dashboard',
            'admin.agen' => 'admin.agents.index',
            'admin.batch' => 'admin.batches.index',
            'admin.pengajuan' => 'admin.applications.index',
            'admin.spk_roc' => 'admin.spk.roc',
            'admin.spk_moora' => 'admin.spk.moora',
            'admin.spk_detail' => 'admin.spk.detail',
            'admin.distribusi' => 'admin.distributions.index',
            'admin.traceability' => 'admin.traceability.index',
            'admin.csat' => 'admin.csat.index',
            'admin.pengaturan' => 'admin.settings.index',
            'admin.rbac' => 'admin.rbac.index',
            'agen.pengajuan' => 'agent.applications.index',
            'agen.distribusi' => 'agent.distribution.index',
            'agen.penerimaan' => 'agent.receipts.index',
            'agen.traceability' => 'agent.traceability.index',
            'agen.csat' => 'agent.csat.create',
        ];

        // Prioritaskan dashboard sesuai peran utama jika diizinkan
        if ($this->isAdmin() && $this->memilikiHakAkses('admin.dashboard')) {
            return 'admin.dashboard';
        }
        if ($this->isAgent() && $this->memilikiHakAkses('agen.dashboard')) {
            return 'agent.dashboard';
        }

        foreach ($petaRoute as $kode => $namaRoute) {
            if ($this->memilikiHakAkses($kode)) {
                return $namaRoute;
            }
        }

        return $this->isAdmin() ? 'admin.dashboard' : 'agent.dashboard';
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
