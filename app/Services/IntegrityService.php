<?php

namespace App\Services;

use App\Models\Distribution;
use App\Models\Receipt;

class IntegrityService
{
    /**
     * Kunci rahasia untuk pembangkitan tanda tangan digital HMAC-SHA256.
     */
    protected function getSecretKey(): string
    {
        return config('app.hmac_secret')
            ?? env('HMAC_SECRET_KEY')
            ?? 'bulog_traceability_secret_key_parepare_2026_secure_hmac';
    }

    /**
     * Bangkitkan tanda tangan HMAC-SHA256 kanonikal untuk data distribusi.
     */
    public function generateDistributionHmac(Distribution $distribution): string
    {
        $tanggalDistribusi = $distribution->tanggal_distribusi instanceof \DateTimeInterface
            ? $distribution->tanggal_distribusi->format('Y-m-d')
            : (string) $distribution->tanggal_distribusi;

        $payload = implode('|', [
            $distribution->kode_distribusi,
            $distribution->id_agen,
            $distribution->id_batch,
            number_format((float) $distribution->jumlah_kg, 2, '.', ''),
            $tanggalDistribusi,
            $distribution->status,
        ]);

        return hash_hmac('sha256', $payload, $this->getSecretKey());
    }

    /**
     * Verifikasi integritas data distribusi terhadap HMAC tersimpan.
     */
    public function verifyDistribution(Distribution $distribution): bool
    {
        if (empty($distribution->hmac_hash)) {
            return false;
        }

        $expected = $this->generateDistributionHmac($distribution);
        return hash_equals($expected, $distribution->hmac_hash);
    }

    /**
     * Bangkitkan tanda tangan HMAC-SHA256 kanonikal untuk data penerimaan.
     */
    public function generateReceiptHmac(Receipt $receipt): string
    {
        $tanggalTerima = $receipt->tanggal_terima instanceof \DateTimeInterface
            ? $receipt->tanggal_terima->format('Y-m-d H:i:s')
            : date('Y-m-d H:i:s', strtotime((string) $receipt->tanggal_terima));

        $payload = implode('|', [
            $receipt->id_distribusi,
            $receipt->id_agen,
            number_format((float) $receipt->jumlah_diterima, 2, '.', ''),
            $tanggalTerima,
            $receipt->status,
        ]);

        return hash_hmac('sha256', $payload, $this->getSecretKey());
    }

    /**
     * Verifikasi integritas data penerimaan terhadap HMAC tersimpan.
     */
    public function verifyReceipt(Receipt $receipt): bool
    {
        if (empty($receipt->hmac_hash)) {
            return false;
        }

        $expected = $this->generateReceiptHmac($receipt);
        return hash_equals($expected, $receipt->hmac_hash);
    }

    /**
     * Audit menyeluruh rantai traceability (Distribusi & Penerimaan).
     */
    public function auditTraceabilityChain(Distribution $distribution): array
    {
        $distValid = $this->verifyDistribution($distribution);
        $expectedDistHash = $this->generateDistributionHmac($distribution);

        $receiptValid = null;
        $expectedReceiptHash = null;

        if ($distribution->penerimaan) {
            $receiptValid = $this->verifyReceipt($distribution->penerimaan);
            $expectedReceiptHash = $this->generateReceiptHmac($distribution->penerimaan);
        }

        $overallValid = $distValid && ($receiptValid === null || $receiptValid === true);

        return [
            'overall_valid' => $overallValid,
            'distribution_valid' => $distValid,
            'distribution_status_label' => $distValid ? 'Valid' : 'Tidak valid (diduga berubah)',
            'distribution_hash' => $distribution->hmac_hash,
            'calculated_distribution_hash' => $expectedDistHash,
            'receipt_valid' => $receiptValid,
            'receipt_status_label' => $receiptValid === null ? 'Belum ada penerimaan' : ($receiptValid ? 'Valid' : 'Tidak valid (diduga berubah)'),
            'receipt_hash' => $distribution->penerimaan ? $distribution->penerimaan->hmac_hash : null,
            'calculated_receipt_hash' => $expectedReceiptHash,
            'status_label' => $overallValid ? 'Valid' : 'Tidak valid (diduga berubah)',
            'verified_at' => now()->translatedFormat('d F Y H:i:s'),
        ];
    }
}
