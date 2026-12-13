<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\AgentCriteriaValue;
use App\Models\Criterion;
use App\Models\Distribution;
use App\Models\Receipt;
use App\Models\RiceApplication;

class CriteriaDataCollectorService
{
    /**
     * Sinkronisasi nilai kriteria (C1-C4) ke tabel nilai_kriteria_agen
     * berdasarkan pengajuan beras yang diverifikasi.
     *
     * C1 (Benefit): pengajuan_beras.jumlah_kebutuhan_kg
     * C2 (Cost)   : pengajuan_beras.stok_tersisa
     * C3 (Benefit): (SUM(penerimaan.jumlah_diterima) / pengajuan_beras.kuota_disetujui) * 100% periode lalu
     * C4 (Benefit): agen.jumlah_pelanggan
     */
    public function syncApplicationCriteria(RiceApplication $pengajuan): array
    {
        $agen = $pengajuan->agen;
        if (!$agen) {
            return [
                'nilai' => [
                    'C1' => (float) $pengajuan->jumlah_kebutuhan_kg,
                    'C2' => (float) $pengajuan->stok_tersisa,
                    'C3' => 85.00,
                    'C4' => 100.0,
                ],
                'detail_c3' => [
                    'nilai' => 85.00,
                    'total_diterima_lalu' => 0.0,
                    'total_kuota_lalu' => 0.0,
                    'periode_lalu' => '-',
                    'rumus_teks' => 'Baseline agen tidak ditemukan = 85,00%',
                ],
            ];
        }

        $periode = $pengajuan->periode
            ?: ($pengajuan->tanggal_dibutuhkan ? $pengajuan->tanggal_dibutuhkan->format('Y-m') : date('Y-m'));

        $detailC3 = $this->hitungDetailPenyerapan($agen, $periode);

        $nilaiKriteria = [
            'C1' => (float) $pengajuan->jumlah_kebutuhan_kg,
            'C2' => (float) $pengajuan->stok_tersisa,
            'C3' => (float) $detailC3['nilai'],
            'C4' => (float) ($agen->jumlah_pelanggan ?: 100),
        ];

        foreach ($nilaiKriteria as $kode => $nilai) {
            $kriteria = Criterion::where('kode_kriteria', $kode)->first();
            if ($kriteria) {
                AgentCriteriaValue::updateOrCreate(
                    [
                        'id_agen' => $agen->id_agen,
                        'id_kriteria' => $kriteria->id_kriteria,
                        'periode' => $periode,
                    ],
                    [
                        'nilai' => $nilai,
                    ]
                );
            }
        }

        return [
            'nilai' => $nilaiKriteria,
            'detail_c3' => $detailC3,
        ];
    }

    /**
     * Hitung Tingkat Penyerapan Periode Sebelumnya (C3):
     * (SUM(penerimaan.jumlah_diterima) / pengajuan_beras.kuota_disetujui) * 100%
     */
    public function hitungDetailPenyerapan(Agent $agen, ?string $periodeSaatIni = null): array
    {
        $periodeSaatIni = $periodeSaatIni ?: date('Y-m');

        // Cari pengajuan periode sebelumnya yang memiliki kuota_disetujui > 0
        $pengajuanLaluQuery = RiceApplication::where('id_agen', $agen->id_agen)
            ->where('status', 'Disetujui')
            ->whereNotNull('kuota_disetujui')
            ->where('kuota_disetujui', '>', 0)
            ->where('periode', '<', $periodeSaatIni)
            ->orderBy('periode', 'desc');

        $pengajuanLaluList = $pengajuanLaluQuery->get();

        // Jika belum ada periode lebih kecil, cek seluruh pengajuan disetujui milik agen yang sudah memiliki penerimaan
        if ($pengajuanLaluList->isEmpty()) {
            $pengajuanLaluList = RiceApplication::where('id_agen', $agen->id_agen)
                ->where('status', 'Disetujui')
                ->whereNotNull('kuota_disetujui')
                ->where('kuota_disetujui', '>', 0)
                ->whereHas('distribusi.penerimaan')
                ->orderBy('periode', 'desc')
                ->get();
        }

        if ($pengajuanLaluList->isEmpty()) {
            return [
                'nilai' => 85.00,
                'total_diterima_lalu' => 0.0,
                'total_kuota_lalu' => 0.0,
                'periode_lalu' => '-',
                'rumus_teks' => 'Baseline agen baru (belum ada riwayat periode lalu) = 85,00%',
            ];
        }

        // Ambil periode terakhir sebelum periode saat ini
        $periodeLalu = $pengajuanLaluList->first()->periode;
        $pengajuanPeriodeLalu = $pengajuanLaluList->where('periode', $periodeLalu);
        $idPengajuanLalu = $pengajuanPeriodeLalu->pluck('id_pengajuan');

        $totalKuotaDisetujui = (float) $pengajuanPeriodeLalu->sum('kuota_disetujui');

        $idDistribusiTerkait = Distribution::whereIn('id_pengajuan', $idPengajuanLalu)
            ->pluck('id_distribusi');

        $totalDiterima = (float) Receipt::whereIn('id_distribusi', $idDistribusiTerkait)
            ->sum('jumlah_diterima');

        if ($totalKuotaDisetujui <= 0) {
            return [
                'nilai' => 85.00,
                'total_diterima_lalu' => 0.0,
                'total_kuota_lalu' => 0.0,
                'periode_lalu' => $periodeLalu,
                'rumus_teks' => 'Baseline (kuota periode lalu tidak tersedia) = 85,00%',
            ];
        }

        $persentase = round(min(100.0, max(0.0, ($totalDiterima / $totalKuotaDisetujui) * 100.0)), 2);

        return [
            'nilai' => $persentase,
            'total_diterima_lalu' => $totalDiterima,
            'total_kuota_lalu' => $totalKuotaDisetujui,
            'periode_lalu' => $periodeLalu,
            'rumus_teks' => '(' . number_format($totalDiterima, 0, ',', '.') . ' / ' . number_format($totalKuotaDisetujui, 0, ',', '.') . ') × 100% = ' . number_format($persentase, 2, ',', '.') . '%',
        ];
    }

    public function calculateAbsorptionRate(Agent $agen, ?string $periodeSaatIni = null): float
    {
        return $this->hitungDetailPenyerapan($agen, $periodeSaatIni)['nilai'];
    }
}
