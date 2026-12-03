<?php

namespace App\Services\Renbang;

use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Response;

class PdfRenderService
{
    /**
     * Render Blade view menjadi berkas PDF binary siap unduh (server-side Dompdf).
     *
     * @param  array<string, mixed>  $data
     */
    public function downloadFromView(
        string $view,
        array $data,
        string $filename,
        string $paperSize = 'a4',
        string $orientation = 'portrait',
        bool $showPageNumbers = true
    ): Response {
        if (! str_ends_with(strtolower($filename), '.pdf')) {
            $filename .= '.pdf';
        }

        $html = view($view, $data)->render();

        $options = new Options;
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);
        $options->set('chroot', public_path());

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper(strtolower($paperSize) ?: 'a4', strtolower($orientation) === 'landscape' ? 'landscape' : 'portrait');
        $dompdf->render();

        if ($showPageNumbers) {
            $canvas = $dompdf->getCanvas();
            $font = $dompdf->getFontMetrics()->getFont('DejaVu Sans', 'normal');
            $width = $canvas->get_width();
            $height = $canvas->get_height();
            $canvas->page_text(
                $width - 115,
                $height - 26,
                'Halaman {PAGE_NUM} / {PAGE_COUNT}',
                $font,
                8,
                [0.35, 0.40, 0.48]
            );
        }

        $pdfOutput = $dompdf->output();

        return response($pdfOutput, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
