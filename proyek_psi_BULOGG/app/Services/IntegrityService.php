<?php

namespace App\Services;

use App\Models\Distribution;
use App\Models\Receipt;

class IntegrityService
{
    /**
     * Get the secret key for HMAC generation.
     */
    protected function getSecretKey(): string
    {
        return config('app.hmac_secret') 
            ?? env('HMAC_SECRET_KEY') 
            ?? 'bulog_traceability_secret_key_parepare_2026_secure_hmac';
    }

    /**
     * Generate canonical HMAC-SHA256 signature for a distribution record.
     */
    public function generateDistributionHmac(Distribution $distribution): string
    {
        $distributionDateStr = $distribution->distribution_date instanceof \DateTimeInterface 
            ? $distribution->distribution_date->format('Y-m-d') 
            : (string) $distribution->distribution_date;

        $payload = implode('|', [
            $distribution->distribution_code,
            $distribution->agent_id,
            $distribution->rice_batch_id,
            number_format((float) $distribution->quantity_kg, 2, '.', ''),
            $distributionDateStr,
            $distribution->status,
        ]);

        return hash_hmac('sha256', $payload, $this->getSecretKey());
    }

    /**
     * Verify data integrity for a distribution record.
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
     * Generate canonical HMAC-SHA256 signature for a receipt record.
     */
    public function generateReceiptHmac(Receipt $receipt): string
    {
        $receivedDateStr = $receipt->received_date instanceof \DateTimeInterface 
            ? $receipt->received_date->format('Y-m-d H:i:s') 
            : date('Y-m-d H:i:s', strtotime((string) $receipt->received_date));

        $payload = implode('|', [
            $receipt->distribution_id,
            $receipt->agent_id,
            number_format((float) $receipt->received_quantity_kg, 2, '.', ''),
            $receivedDateStr,
            $receipt->status,
        ]);

        return hash_hmac('sha256', $payload, $this->getSecretKey());
    }

    /**
     * Verify data integrity for a receipt record.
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
     * Perform comprehensive audit on a distribution and receipt chain.
     */
    public function auditTraceabilityChain(Distribution $distribution): array
    {
        $distValid = $this->verifyDistribution($distribution);
        $expectedDistHash = $this->generateDistributionHmac($distribution);

        $receiptValid = null;
        $expectedReceiptHash = null;

        if ($distribution->receipt) {
            $receiptValid = $this->verifyReceipt($distribution->receipt);
            $expectedReceiptHash = $this->generateReceiptHmac($distribution->receipt);
        }

        $overallValid = $distValid && ($receiptValid === null || $receiptValid === true);

        return [
            'overall_valid' => $overallValid,
            'distribution_valid' => $distValid,
            'distribution_hash' => $distribution->hmac_hash,
            'calculated_distribution_hash' => $expectedDistHash,
            'receipt_valid' => $receiptValid,
            'receipt_hash' => $distribution->receipt ? $distribution->receipt->hmac_hash : null,
            'calculated_receipt_hash' => $expectedReceiptHash,
            'status_label' => $overallValid ? 'Terverifikasi & Valid' : 'Peringatan: Integritas Rusak / Diduga Manipulasi',
            'verified_at' => now()->translatedFormat('d F Y H:i:s'),
        ];
    }
}

