<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\PDF;
use Dompdf\Frame;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

abstract class Controller
{
    /**
     * Unique inside one company, or inside one user's own records when that
     * user does not belong to a company. Other companies may reuse the value.
     */
    protected function uniqueForOwner(string $table, string $column, ?int $companyId, ?int $userId): Unique
    {
        return Rule::unique($table, $column)->where(function ($query) use ($companyId, $userId) {
            if ($companyId) {
                $query->where('company_id', $companyId);
            } else {
                $query->whereNull('company_id')->where('created_by', $userId);
            }
        });
    }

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

        $fonts = [
            'normal' => 'NotoSansBengali.ttf',
            'bold' => 'noto_sans_bengali_bold_af66e0edcf4032410da861b5d5d294f6.ttf',
        ];

        foreach ($fonts as $weight => $file) {
            $fontRegistered = $dompdf->getFontMetrics()->registerFont([
                'family' => 'Noto Sans Bengali',
                'weight' => $weight,
                'style' => 'normal',
            ], 'file://'.str_replace('\\', '/', public_path('assets/fonts/'.$file)));

            if (! $fontRegistered) {
                throw new \RuntimeException('Unable to register the Bengali font for PDF output.');
            }
        }
    }

    /**
     * An 80mm receipt on one page that is exactly as long as its content.
     *
     * @param  array<string, mixed>  $data
     */
    protected function narrowReceiptPdf(string $view, array $data): PDF
    {
        $width = 80 * 2.83465;
        $contentHeight = 0.0;

        $probe = app('dompdf.wrapper')->loadView($view, $data)->setPaper([0, 0, $width, 14000]);
        $this->configureBengaliPdfFont($probe);
        $probe->getDomPDF()->setCallbacks([[
            'event' => 'end_frame',
            'f' => function (Frame $frame) use (&$contentHeight): void {
                if ($frame->get_node()->nodeName === 'body') {
                    $contentHeight = max($contentHeight, (float) $frame->get_margin_height());
                }
            },
        ]]);
        $probe->render();

        return app('dompdf.wrapper')->loadView($view, $data)->setPaper([0, 0, $width, $contentHeight + 40]);
    }
}
