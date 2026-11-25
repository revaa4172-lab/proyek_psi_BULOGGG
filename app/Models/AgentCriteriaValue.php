<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentCriteriaValue extends Model
{
    use HasFactory;

    protected $table = 'nilai_kriteria_agen';
    protected $primaryKey = 'id_nilai';

    protected $fillable = [
        'id_agen',
        'id_kriteria',
        'nilai',
        'periode',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
    ];

    public function agen()
    {
        return $this->belongsTo(Agent::class, 'id_agen', 'id_agen');
    }

    public function kriteria()
    {
        return $this->belongsTo(Criterion::class, 'id_kriteria', 'id_kriteria');
    }
}
