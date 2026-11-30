<?php

namespace App\Support;

use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvExportHelper
{
    /**
     * Create a UTF-8 BOM CSV download response and pass the open stream handle to the writer callback.
     */
    public static function streamDownload(string $fileName, callable $writer): StreamedResponse
    {
        return response()->streamDownload(function () use ($writer): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM untuk kompatibilitas Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            $writer($handle);

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Neutralize spreadsheet formula prefixes on user-supplied text cells.
     */
    public static function sanitizeCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '@'], true)) {
            return "'".$value;
        }

        if (strlen($value) > 1 && $value[0] === '-') {
            return "'".$value;
        }

        return $value;
    }

    /**
     * Format numeric value to Rupiah display string.
     */
    public static function formatIdr(float $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}

