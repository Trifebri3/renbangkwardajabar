<?php

namespace App\Services\Renbang;

use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class DocxExportService
{
    /**
     * Hasilkan dokumen Microsoft Word (.docx) valid menggunakan native OOXML ZipArchive.
     *
     * @param  list<array{title: string, content: string}>  $sections
     * @param  list<array{headers: list<string>, rows: list<list<string>>}>  $tables
     */
    public function downloadDocx(
        string $filename,
        string $title,
        string $subtitle,
        array $sections,
        array $tables = []
    ): StreamedResponse {
        if (! str_ends_with(strtolower($filename), '.docx')) {
            $filename .= '.docx';
        }

        $bodyXml = '';
        $bodyXml .= $this->paragraphXml($title, true, 32);
        if ($subtitle !== '') {
            $bodyXml .= $this->paragraphXml($subtitle, false, 22);
        }
        $bodyXml .= $this->paragraphXml('Dokumen Resmi — RENBANG Management Center (Kwarda Jawa Barat)', false, 18);
        $bodyXml .= $this->paragraphXml('Tanggal Ekspor: '.now()->format('d/m/Y H:i').' WIB', false, 18);
        $bodyXml .= $this->paragraphXml('', false, 16);

        foreach ($sections as $section) {
            $bodyXml .= $this->paragraphXml($section['title'] ?? 'Bagian', true, 26);
            $lines = preg_split('/\r\n|\r|\n/', (string) ($section['content'] ?? '')) ?: [];
            foreach ($lines as $line) {
                $bodyXml .= $this->paragraphXml($line, false, 21);
            }
            $bodyXml .= $this->paragraphXml('', false, 12);
        }

        foreach ($tables as $tbl) {
            $bodyXml .= $this->tableXml($tbl['headers'], $tbl['rows']);
            $bodyXml .= $this->paragraphXml('', false, 16);
        }

        $documentXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:body>'.$bodyXml.'<w:sectPr><w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1134" w:right="1134" w:bottom="1134" w:left="1134"/></w:sectPr></w:body>'
            .'</w:document>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            .'</Types>';

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            .'</Relationships>';

        $tmpFile = tempnam(sys_get_temp_dir(), 'renbang_docx_');
        $zip = new ZipArchive;
        $zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $relsXml);
        $zip->addFromString('word/document.xml', $documentXml);
        $zip->close();

        $binary = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return response()->streamDownload(function () use ($binary): void {
            echo $binary;
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ]);
    }

    protected function paragraphXml(string $text, bool $bold = false, int $halfPoints = 22): string
    {
        $escaped = htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $boldXml = $bold ? '<w:b/>' : '';

        return "<w:p><w:r><w:rPr>{$boldXml}<w:sz w:val=\"{$halfPoints}\"/></w:rPr><w:t xml:space=\"preserve\">{$escaped}</w:t></w:r></w:p>";
    }

    /**
     * @param  list<string>  $headers
     * @param  list<list<string>>  $rows
     */
    protected function tableXml(array $headers, array $rows): string
    {
        $xml = '<w:tbl><w:tblPr><w:tblBorders>'
            .'<w:top w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/>'
            .'<w:left w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/>'
            .'<w:bottom w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/>'
            .'<w:right w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/>'
            .'<w:insideH w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/>'
            .'<w:insideV w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/>'
            .'</w:tblBorders></w:tblPr>';

        $xml .= '<w:tr>';
        foreach ($headers as $h) {
            $xml .= '<w:tc>'.$this->paragraphXml($h, true, 18).'</w:tc>';
        }
        $xml .= '</w:tr>';

        foreach ($rows as $row) {
            $xml .= '<w:tr>';
            foreach ($row as $cell) {
                $xml .= '<w:tc>'.$this->paragraphXml((string) $cell, false, 18).'</w:tc>';
            }
            $xml .= '</w:tr>';
        }

        $xml .= '</w:tbl>';

        return $xml;
    }
}
