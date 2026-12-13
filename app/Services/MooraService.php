<?php

namespace App\Services;

use App\Models\QuotaRecommendation;
use App\Models\RiceBatch;

class MooraService
{
    protected RocService $rocService;

    public function __construct(RocService $rocService)
    {
        $this->rocService = $rocService;
    }

    /**
     * Perhitungan MOORA transparan lengkap dengan:
     * - Pembagi akar kuadrat tiap kolom sqrt(sum(x_ij^2))
     * - Matriks normalisasi vektor x*_ij
     * - Matriks normalisasi terbobot W_j * x*_ij
     * - Nilai preferensi y_i = sum(Benefit) - sum(Cost)
     * - Pergeseran jika y_i < 0: s_i = y_i - y_min + epsilon (epsilon = 0,001)
     * - Total stok tersedia dari SUM(batch_beras.stok_tersisa)
     * - Konversi alokasi: Proporsi, Kuota Awal, Batas Kebutuhan Terverifikasi,
     *   Redistribusi Sisa Stok, hingga Rekomendasi Kuota Akhir (pembulatan ke bawah kelipatan 10 kg).
     */
    public function calculateQuotaRecommendations(?string $periode = null, ?float $stokManual = null): array
    {
        $periode = $periode ?: date('Y-m');

        // 1. Jalankan perhitungan ROC terlebih dahulu (CSAT TIDAK memengaruhi ROC/MOORA)
        $rocResult = $this->rocService->calculateRanking($periode);

        if (empty($rocResult['rankings'])) {
            return [
                'status' => 'empty',
                'period' => $periode,
                'message' => 'Perhitungan MOORA belum dapat diproses karena belum ada pengajuan agen berstatus Diverifikasi.',
                'roc' => $rocResult,
                'recommendations' => [],
                'active_batches' => collect(),
            ];
        }

        $periode = $rocResult['period'];
        $weights = $rocResult['weights'];
        $kriteriaList = $rocResult['criteria'];
        $rankings = $rocResult['rankings'];
        $m = count($rankings);

        // 2. Total Stok Beras Tersedia dari SUM(batch_beras.stok_tersisa)
        $activeBatches = RiceBatch::where('stok_tersisa', '>', 0)
            ->orderBy('tanggal_masuk', 'asc')
            ->get();
        $dbStock = (float) RiceBatch::sum('stok_tersisa');
        $availableStock = ($stokManual !== null && $stokManual > 0) ? $stokManual : $dbStock;

        // 3. Hitung pembagi akar kuadrat tiap kolom: sqrt(sum(x_ij^2))
        $sumSquares = [];
        $sqrtDivisors = [];

        foreach ($kriteriaList as $kriteria) {
            $kode = $kriteria->kode_kriteria;
            $sumSquares[$kode] = 0.0;
        }

        foreach ($rankings as $row) {
            foreach ($kriteriaList as $kriteria) {
                $kode = $kriteria->kode_kriteria;
                $val = (float) ($row['values'][$kode] ?? 0.0);
                $sumSquares[$kode] += ($val * $val);
            }
        }

        foreach ($kriteriaList as $kriteria) {
            $kode = $kriteria->kode_kriteria;
            $sqrtDivisors[$kode] = $sumSquares[$kode] > 0 ? sqrt($sumSquares[$kode]) : 1.0;
        }

        // 4. Matriks Normalisasi Vektor (x*_ij), Matriks Terbobot (W_j * x*_ij), dan Nilai Preferensi y_i
        $minPreference = PHP_FLOAT_MAX;
        $preferenceData = [];

        foreach ($rankings as $row) {
            $vectorNorm = [];
            $weightedNorm = [];
            $benefitSum = 0.0;
            $costSum = 0.0;

            foreach ($kriteriaList as $kriteria) {
                $kode = $kriteria->kode_kriteria;
                $val = (float) ($row['values'][$kode] ?? 0.0);
                $w = (float) ($weights[$kode] ?? 0.0);

                $xStar = $val / $sqrtDivisors[$kode];
                $wXStar = $w * $xStar;

                $vectorNorm[$kode] = round($xStar, 4);
                $weightedNorm[$kode] = round($wXStar, 4);

                if ($kriteria->isBenefit()) {
                    $benefitSum += $wXStar;
                } else {
                    $costSum += $wXStar;
                }
            }

            $y_i = $benefitSum - $costSum;
            if ($y_i < $minPreference) {
                $minPreference = $y_i;
            }

            $pengajuan = $row['pengajuan'];
            $kebutuhanTerverifikasi = $pengajuan
                ? (float) $pengajuan->jumlah_kebutuhan_kg
                : (float) ($row['values']['C1'] ?? 0.0);

            $preferenceData[] = [
                'id_agen' => $row['id_agen'],
                'agen' => $row['agen'],
                'pengajuan' => $pengajuan,
                'values' => $row['values'],
                'vector_norm' => $vectorNorm,
                'weighted_norm' => $weightedNorm,
                'sum_benefit' => round($benefitSum, 4),
                'sum_cost' => round($costSum, 4),
                'preference_raw' => $y_i,
                'preference_rounded' => round($y_i, 4),
                'roc_score' => $row['final_score'],
                'roc_rank' => $row['peringkat'],
                'needed_quantity_kg' => $kebutuhanTerverifikasi,
            ];
        }

        // 5. Pergeseran Nilai Negatif: jika terdapat y_i < 0 (atau y_min <= 0), s_i = y_i - y_min + epsilon (epsilon = 0,001)
        $epsilon = 0.001;
        $perluPergeseran = $minPreference < 0;
        $totalShifted = 0.0;

        foreach ($preferenceData as &$pRow) {
            if ($perluPergeseran) {
                $shifted = ($pRow['preference_raw'] - $minPreference) + $epsilon;
            } elseif ($minPreference == 0.0) {
                $shifted = $pRow['preference_raw'] + $epsilon;
                $perluPergeseran = true;
            } else {
                $shifted = $pRow['preference_raw'];
            }
            $pRow['shifted_preference'] = $shifted;
            $pRow['shifted_rounded'] = round($shifted, 4);
            $totalShifted += $shifted;
        }
        unset($pRow);

        // 6. Konversi Alokasi: Proporsi, Kuota Awal, Batas Kebutuhan Terverifikasi, & Redistribusi Sisa Stok
        $totalNeeded = 0.0;
        foreach ($preferenceData as $pRow) {
            $totalNeeded += $pRow['needed_quantity_kg'];
        }

        $allocated = [];
        $redistributed = [];
        $remainingStock = $availableStock;

        // Tahap 1: Proporsi & Kuota Awal dibatasi kebutuhan terverifikasi
        foreach ($preferenceData as &$pRow) {
            $prop = $totalShifted > 0 ? ($pRow['shifted_preference'] / $totalShifted) : ($m > 0 ? (1.0 / $m) : 0.0);
            $kuotaAwal = $prop * $availableStock;
            $kuotaBatas = min($kuotaAwal, $pRow['needed_quantity_kg']);

            $pRow['proportion'] = $prop;
            $pRow['initial_quota_kg'] = $kuotaAwal;
            $pRow['clamped_quota_kg'] = $kuotaBatas;

            $allocated[$pRow['id_agen']] = $kuotaBatas;
            $redistributed[$pRow['id_agen']] = 0.0;
            $remainingStock -= $kuotaBatas;
        }
        unset($pRow);

        // Tahap 2: Redistribusi Sisa Stok iteratif kepada agen yang kebutuhannya belum terpenuhi penuh
        $maxIterasi = 10;
        $iterasi = 0;
        while ($remainingStock > 0.01 && $iterasi < $maxIterasi) {
            $iterasi++;
            $unmetIds = [];
            $unmetShiftedSum = 0.0;

            foreach ($preferenceData as $pRow) {
                $idA = $pRow['id_agen'];
                if (($pRow['needed_quantity_kg'] - $allocated[$idA]) > 0.01) {
                    $unmetIds[] = $idA;
                    $unmetShiftedSum += $pRow['shifted_preference'];
                }
            }

            if (empty($unmetIds) || $unmetShiftedSum <= 0) {
                break;
            }

            $terdistribusiPutaran = 0.0;
            foreach ($preferenceData as $pRow) {
                $idA = $pRow['id_agen'];
                if (in_array($idA, $unmetIds, true)) {
                    $sisaKebutuhan = $pRow['needed_quantity_kg'] - $allocated[$idA];
                    $tambahan = ($pRow['shifted_preference'] / $unmetShiftedSum) * $remainingStock;
                    $tambahanFinal = min($tambahan, $sisaKebutuhan);

                    $allocated[$idA] += $tambahanFinal;
                    $redistributed[$idA] += $tambahanFinal;
                    $terdistribusiPutaran += $tambahanFinal;
                }
            }

            if ($terdistribusiPutaran <= 0.01) {
                break;
            }
            $remainingStock -= $terdistribusiPutaran;
        }

        // 7. Pembulatan ke bawah kelipatan 10 kg untuk Rekomendasi Kuota Akhir
        $finalRecommendations = [];
        $totalRecommended = 0.0;

        foreach ($preferenceData as &$pRow) {
            $idA = $pRow['id_agen'];
            $kuotaSebelumBulat = $allocated[$idA];
            $pRow['redistribution_kg'] = $redistributed[$idA];
            $pRow['pre_rounded_quota_kg'] = $kuotaSebelumBulat;

            // Pembulatan ke bawah kelipatan 10 kg (floor)
            $rekomendasiAkhir = floor($kuotaSebelumBulat / 10.0) * 10.0;
            // Pastikan tidak melebihi batas kebutuhan terverifikasi
            if ($rekomendasiAkhir > $pRow['needed_quantity_kg']) {
                $rekomendasiAkhir = floor($pRow['needed_quantity_kg'] / 10.0) * 10.0;
            }
            $rekomendasiAkhir = max(0.0, $rekomendasiAkhir);

            $pRow['recommended_quota_kg'] = $rekomendasiAkhir;
            $totalRecommended += $rekomendasiAkhir;

            $sudahDisetujui = $pRow['pengajuan'] && $pRow['pengajuan']->status === 'Disetujui';

            QuotaRecommendation::updateOrCreate(
                [
                    'id_agen' => $idA,
                    'periode' => $periode,
                ],
                [
                    'id_pengajuan' => $pRow['pengajuan'] ? $pRow['pengajuan']->id_pengajuan : null,
                    'skor_moora' => round($pRow['preference_raw'], 4),
                    'skor_geser' => round($pRow['shifted_preference'], 4),
                    'proporsi_alokasi' => round($pRow['proportion'], 6),
                    'kebutuhan_diajukan_kg' => $pRow['needed_quantity_kg'],
                    'rekomendasi_kuota_kg' => $rekomendasiAkhir,
                    'stok_tersedia_saat_hitung_kg' => $availableStock,
                    'status_persetujuan' => $sudahDisetujui ? 'Disetujui' : 'Diajukan',
                ]
            );

            $finalRecommendations[] = $pRow;
        }
        unset($pRow);

        // Urutkan rekomendasi berdasarkan nilai preferensi MOORA tertinggi
        usort($finalRecommendations, function ($a, $b) {
            return $b['preference_raw'] <=> $a['preference_raw'];
        });

        $remainingSurplusStock = max(0.0, $availableStock - $totalRecommended);

        return [
            'status' => 'success',
            'period' => $periode,
            'roc' => $rocResult,
            'weights' => $weights,
            'criteria' => $kriteriaList,
            'sum_squares' => $sumSquares,
            'sqrt_divisors' => $sqrtDivisors,
            'y_min' => round($minPreference, 4),
            'y_min_raw' => $minPreference,
            'epsilon' => $epsilon,
            'perlu_pergeseran' => $perluPergeseran,
            'total_shifted' => round($totalShifted, 4),
            'db_stock' => $dbStock,
            'available_stock' => $availableStock,
            'active_batches' => $activeBatches,
            'total_needed' => $totalNeeded,
            'total_recommended' => $totalRecommended,
            'remaining_surplus' => $remainingSurplusStock,
            'recommendations' => $finalRecommendations,
        ];
    }
}
