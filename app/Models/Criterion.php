<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    use HasFactory;

    protected $table = 'kriteria';
    protected $primaryKey = 'id_kriteria';

    protected $fillable = [
        'kode_kriteria',
        'nama_kriteria',
        'jenis_kriteria',
        'urutan_kepentingan',
        'bobot_roc',
        'sumber_data',
        'keterangan',
    ];

    protected $casts = [
        'urutan_kepentingan' => 'integer',
        'bobot_roc' => 'decimal:4',
    ];

    public function nilaiAgen()
    {
        return $this->hasMany(AgentCriteriaValue::class, 'id_kriteria', 'id_kriteria');
    }

    public function isBenefit(): bool
    {
        return strtolower($this->jenis_kriteria) === 'benefit';
    }

    public function isCost(): bool
    {
        return strtolower($this->jenis_kriteria) === 'cost';
    }
}
