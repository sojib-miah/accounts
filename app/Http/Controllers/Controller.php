<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\PDF;

abstract class Controller
{
    protected function configureBengaliPdfFont(PDF $pdf): void
    {
        $fontDirectory = storage_path('fonts');

        if (! is_dir($fontDirectory) && ! mkdir($fontDirectory, 0775, true) && ! is_dir($fontDirectory)) {
            throw new \RuntimeException('Unable to create the PDF font cache directory.');
        }

        $dompdf = $pdf->getDomPDF();
        $options = $dompdf->getOptions();
        $options->set('fontDir', $fontDirectory);
        $options->set('fontCache', $fontDirectory);
        $options->set('defaultFont', 'Noto Sans Bengali');

        $fontPath = 'file://'.str_replace('\\', '/', public_path('assets/fonts/NotoSansBengali.ttf'));
        $fontRegistered = $dompdf->getFontMetrics()->registerFont([
            'family' => 'Noto Sans Bengali',
            'weight' => 'normal',
            'style' => 'normal',
        ], $fontPath);

        if (! $fontRegistered) {
            throw new \RuntimeException('Unable to register the Bengali font for PDF output.');
        }
    }
}
