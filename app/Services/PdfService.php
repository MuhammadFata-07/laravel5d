<?php

namespace App\Services;

use Spipu\Html2Pdf\Html2Pdf;

class PdfService
{
    /**
     * Ubah HTML menjadi respons PDF (tampil di browser atau diunduh).
     */
    public static function make(string $html, string $filename, string $orientation = 'P', bool $download = false)
    {
        $pdf = new Html2Pdf($orientation, 'A4', 'en', true, 'UTF-8', [12, 10, 12, 10]);
        $pdf->writeHTML($html);

        return response($pdf->output($filename, 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => ($download ? 'attachment' : 'inline') . '; filename="' . $filename . '"',
        ]);
    }
}
