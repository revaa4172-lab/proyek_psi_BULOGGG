<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiceBatch extends Model
{
    use HasFactory;

    protected $table = 'batch_beras';
    protected $primaryKey = 'id_batch';

    protected $fillable = [
        'kode_batch',
        'nama_produk',
        'jenis_beras',
        'sumber_pemasok',
        'kadar_air_persen',
        'mutu_kualitas',
        'stok_awal',
        'stok_tersisa',
        'tanggal_masuk',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'stok_awal' => 'decimal:2',
        'stok_tersisa' => 'decimal:2',
        'kadar_air_persen' => 'decimal:2',
        'tanggal_masuk' => 'date',
    ];

    public function distribusi()
    {
        return $this->hasMany(Distribution::class, 'id_batch', 'id_batch');
    }

    public function stokCukup(float $jumlah): bool
    {
        return (float) $this->stok_tersisa >= $jumlah;
    }

    public function kurangiStok(float $jumlah): bool
    {
        if (!$this->stokCukup($jumlah)) {
            return false;
        }

        $this->stok_tersisa = max(0, (float) $this->stok_tersisa - $jumlah);
        if ($this->stok_tersisa <= 0) {
            $this->status = 'Nonaktif';
        }
        return $this->save();
    }

    public function kembalikanStok(float $jumlah): bool
    {
        $this->stok_tersisa = (float) $this->stok_tersisa + $jumlah;
        if ($this->stok_tersisa > 0) {
            $this->status = 'Aktif';
        }
        return $this->save();
    }
}
