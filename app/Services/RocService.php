<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\Criterion;
use App\Models\RankingResult;
use App\Models\RiceApplication;

class RocService
{
    protected CriteriaDataCollectorService $collector;

    public function __construct(CriteriaDataCollectorService $collector)
    {
        $this->collector = $collector;
    }

    /**
     * Hitung bobot ROC (Rank Order Centroid) secara transparan beserta rincian pecahan.
     * Rumus: W(k) = (1/n) * sum_{i=k}^n (1/i)
     */
    public function calculateWeightsDetailed(): array
    {
        $kriteriaList = Criterion::orderBy('urutan_kepentingan', 'asc')->get();
        $n = $kriteriaList->count();

        if ($n === 0) {
            return [
                'n' => 0,
                'weights' => [],
                'details' => [],
                'total_bobot' => 0.0,
                'penyesuaian_pembulatan' => 0.0,
            ];
        }

        $weights = [];
        $details = [];
        $totalWeight = 0.0;

        foreach ($kriteriaList as $kriteria) {
            $k = max(1, min($n, (int) $kriteria->urutan_kepentingan));
            $sum = 0.0;
            $pecahanParts = [];

            for ($i = $k; $i <= $n; $i++) {
                $sum += (1.0 / $i);
                $pecahanParts[] = $i === 1 ? '1' : "1/{$i}";
            }

            $bobotMentah = $sum / $n;
            $bobotBulat = round($bobotMentah, 4);

            $weights[$kriteria->kode_kriteria] = $bobotBulat;
            $totalWeight += $bobotBulat;

            $details[$kriteria->kode_kriteria] = [
                'id_kriteria' => $kriteria->id_kriteria,
                'kode_kriteria' => $kriteria->kode_kriteria,
                'nama_kriteria' => $kriteria->nama_kriteria,
                'jenis_kriteria' => $kriteria->jenis_kriteria,
                'urutan_kepentingan' => $k,
                'sumber_data' => $kriteria->sumber_data,
                'pecahan_str' => implode(' + ', $pecahanParts),
                'rumus_penjabaran' => "(1/{$n}) × (" . implode(' + ', $pecahanParts) . ')',
                'jumlah_pecahan' => round($sum, 4),
                'bobot_mentah' => $bobotMentah,
                'bobot_akhir' => $bobotBulat,
            ];

            $kriteria->update(['bobot_roc' => $bobotBulat]);
        }

        // Pastikan total bobot tepat 1,0000 akibat pembulatan 4 desimal
        $delta = round(1.0 - $totalWeight, 4);
        if (abs($delta) > 0 && isset($kriteriaList[0])) {
            $kodePertama = $kriteriaList[0]->kode_kriteria;
            $weights[$kodePertama] = round($weights[$kodePertama] + $delta, 4);
            $details[$kodePertama]['bobot_akhir'] = $weights[$kodePertama];
            $details[$kodePertama]['catatan_pembulatan'] = 'Penyesuaian pembulatan ' . ($delta > 0 ? '+' : '') . number_format($delta, 4, ',', '.') . ' agar total bobot = 1,0000';
            $kriteriaList[0]->update(['bobot_roc' => $weights[$kodePertama]]);
            $totalWeight = round(array_sum($weights), 4);
        }

        return [
            'n' => $n,
            'weights' => $weights,
            'details' => $details,
            'total_bobot' => round(array_sum($weights), 4),
            'penyesuaian_pembulatan' => $delta,
        ];
    }

    /**
     * Wrapper kompatibilitas untuk menghitung bobot ROC saja.
     */
    public function calculateWeights(): array
    {
        return $this->calculateWeightsDetailed()['weights'];
    }

    /**
     * Hitung peringkat prioritas agen dengan metode ROC beserta seluruh tahap perhitungannya.
     */
    public function calculateRanking(?string $periode = null): array
    {
        $periode = $periode ?: date('Y-m');

        // 1. Hitung bobot ROC
        $weightData = $this->calculateWeightsDetailed();
        $weights = $weightData['weights'];
        $kriteriaList = Criterion::orderBy('urutan_kepentingan', 'asc')->get();

        // 2. Ambil pengajuan berstatus 'Diverifikasi' pada periode terpilih
        $sumberStatus = 'Diverifikasi';
        $pengajuanList = RiceApplication::with('agen')
            ->where('status', 'Diverifikasi')
            ->where('periode', $periode)
            ->orderBy('id_agen', 'asc')
            ->get();

        // Jika tidak ada 'Diverifikasi' di periode tersebut, cek seluruh pengajuan berstatus 'Diverifikasi'
        if ($pengajuanList->isEmpty()) {
            $pengajuanList = RiceApplication::with('agen')
                ->where('status', 'Diverifikasi')
                ->orderBy('periode', 'desc')
                ->orderBy('id_agen', 'asc')
                ->get();

            if ($pengajuanList->isNotEmpty()) {
                $periode = $pengajuanList->first()->periode ?: $periode;
                $pengajuanList = $pengajuanList->where('periode', $periode)->values();
            }
        }

        // Jika seluruh pengajuan periode ini sudah berstatus 'Disetujui' (pasca-penetapan kuota), tampilkan data periode tersebut agar tabel tetap informatif
        if ($pengajuanList->isEmpty()) {
            $sumberStatus = 'Diverifikasi / Disetujui';
            $pengajuanList = RiceApplication::with('agen')
                ->whereIn('status', ['Diverifikasi', 'Disetujui'])
                ->where('periode', $periode)
                ->orderBy('id_agen', 'asc')
                ->get();

            if ($pengajuanList->isEmpty()) {
                $pengajuanList = RiceApplication::with('agen')
                    ->whereIn('status', ['Diverifikasi', 'Disetujui'])
                    ->orderBy('periode', 'desc')
                    ->orderBy('id_agen', 'asc')
                    ->get();

                if ($pengajuanList->isNotEmpty()) {
                    $periode = $pengajuanList->first()->periode ?: $periode;
                    $pengajuanList = $pengajuanList->where('periode', $periode)->values();
                }
            }
        }

        // Pastikan unik per agen (ambil pengajuan terbaru per agen pada periode tersebut)
        $pengajuanUnik = $pengajuanList->unique('id_agen')->values();

        if ($pengajuanUnik->isEmpty()) {
            return [
                'period' => $periode,
                'sumber_status' => $sumberStatus,
                'weights' => $weights,
                'weight_details' => $weightData['details'],
                'total_bobot' => $weightData['total_bobot'],
                'criteria' => $kriteriaList,
                'matrix' => [],
                'col_max' => [],
                'col_min' => [],
                'rankings' => [],
                'message' => 'Belum ada pengajuan agen berstatus Diverifikasi untuk diproses.',
            ];
        }

        // 3. Bangun Matriks Keputusan X langsung dari sumber data resmi & sinkronisasi ke nilai_kriteria_agen
        $matrix = [];
        $colMax = [];
        $colMin = [];

        foreach ($kriteriaList as $kriteria) {
            $colMax[$kriteria->kode_kriteria] = null;
            $colMin[$kriteria->kode_kriteria] = null;
        }

        foreach ($pengajuanUnik as $pengajuan) {
            $agen = $pengajuan->agen;
            if (!$agen) {
                continue;
            }

            $synced = $this->collector->syncApplicationCriteria($pengajuan);
            $nilai = $synced['nilai'];
            $detailC3 = $synced['detail_c3'];

            foreach ($kriteriaList as $kriteria) {
                $kode = $kriteria->kode_kriteria;
                $val = (float) ($nilai[$kode] ?? 0.0);

                if ($colMax[$kode] === null || $val > $colMax[$kode]) {
                    $colMax[$kode] = $val;
                }
                if ($colMin[$kode] === null || $val < $colMin[$kode]) {
                    $colMin[$kode] = $val;
                }
            }

            $matrix[$agen->id_agen] = [
                'id_agen' => $agen->id_agen,
                'agen' => $agen,
                'pengajuan' => $pengajuan,
                'values' => $nilai,
                'detail_c3' => $detailC3,
            ];
        }

        // 4. Normalisasi Matriks ROC (r_ij) & Perkalian Terbobot (W_j * r_ij)
        $rankingData = [];

        foreach ($matrix as $idAgen => $row) {
            $normalizedRow = [];
            $weightedRow = [];
            $rincianRumusNormalisasi = [];
            $finalScore = 0.0;

            foreach ($kriteriaList as $kriteria) {
                $kode = $kriteria->kode_kriteria;
                $val = (float) ($row['values'][$kode] ?? 0.0);
                $w = (float) ($weights[$kode] ?? 0.0);

                if ($kriteria->isBenefit()) {
                    $max = ($colMax[$kode] ?? 0) > 0 ? $colMax[$kode] : 1.0;
                    $r = $val / $max;
                    $rincianRumusNormalisasi[$kode] = number_format($val, 2, ',', '.') . ' / ' . number_format($max, 2, ',', '.');
                } else {
                    // Cost: X_min / X_ij (jika X_ij == 0, tangani aman)
                    $min = $colMin[$kode] ?? 0;
                    if ($val <= 0) {
                        $r = 1.0;
                        $rincianRumusNormalisasi[$kode] = 'Stok 0 (prioritas maks = 1,0000)';
                    } else {
                        $r = $min > 0 ? ($min / $val) : (1.0 / $val);
                        $rincianRumusNormalisasi[$kode] = number_format($min, 2, ',', '.') . ' / ' . number_format($val, 2, ',', '.');
                    }
                }

                $wKaliR = $w * $r;
                $normalizedRow[$kode] = round($r, 4);
                $weightedRow[$kode] = round($wKaliR, 4);
                $finalScore += $wKaliR;
            }

            $rankingData[] = [
                'id_agen' => $idAgen,
                'agen' => $row['agen'],
                'pengajuan' => $row['pengajuan'],
                'values' => $row['values'],
                'detail_c3' => $row['detail_c3'],
                'normalized' => $normalizedRow,
                'normalized_formulas' => $rincianRumusNormalisasi,
                'weighted' => $weightedRow,
                'final_score' => round($finalScore, 4),
            ];
        }

        // 5. Urutkan descending berdasarkan skor prioritas akhir
        usort($rankingData, function ($a, $b) {
            return $b['final_score'] <=> $a['final_score'];
        });

        // 6. Tetapkan peringkat & simpan ke tabel hasil_ranking
        $total = count($rankingData);
        foreach ($rankingData as $idx => &$item) {
            $rank = $idx + 1;
            $item['peringkat'] = $rank;

            if ($rank <= max(1, (int) ceil($total * 0.35))) {
                $prioritas = 'Prioritas Tinggi';
            } elseif ($rank <= max(2, (int) ceil($total * 0.70))) {
                $prioritas = 'Prioritas Sedang';
            } else {
                $prioritas = 'Prioritas Rendah';
            }
            $item['tingkat_prioritas'] = $prioritas;

            RankingResult::updateOrCreate(
                [
                    'id_agen' => $item['id_agen'],
                    'periode' => $periode,
                ],
                [
                    'id_pengajuan' => $item['pengajuan']->id_pengajuan ?? null,
                    'skor_akhir' => $item['final_score'],
                    'peringkat' => $rank,
                    'tingkat_prioritas' => $prioritas,
                    'waktu_hitung' => now(),
                ]
            );
        }
        unset($item);

        return [
            'period' => $periode,
            'sumber_status' => $sumberStatus,
            'weights' => $weights,
            'weight_details' => $weightData['details'],
            'total_bobot' => $weightData['total_bobot'],
            'penyesuaian_pembulatan' => $weightData['penyesuaian_pembulatan'],
            'criteria' => $kriteriaList,
            'matrix' => $matrix,
            'col_max' => $colMax,
            'col_min' => $colMin,
            'rankings' => $rankingData,
        ];
    }
}
