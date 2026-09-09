<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class ExcelSpreadsheetService
{
    /**
     * Download data sebagai spreadsheet XML (kompatibel penuh dengan Microsoft Excel .xls).
     *
     * @param  string  $filename  Nama berkas (akan berakhiran .xls)
     * @param  string  $sheetTitle  Nama lembar kerja
     * @param  array<string>  $headers  Judul kolom
     * @param  array<array<mixed>>  $rows  Data baris
     * @param  array<string, string>  $columnFormats  Format kolom opsional ('anggaran' => 'currency', 'target' => 'number')
     */
    public function downloadXmlSpreadsheet(string $filename, string $sheetTitle, array $headers, array $rows, array $columnFormats = []): StreamedResponse
    {
        if (! str_ends_with(strtolower($filename), '.xls')) {
            $filename .= '.xls';
        }

        $headersXml = '';
        foreach ($headers as $h) {
            $cleanH = htmlspecialchars((string) $h, ENT_XML1, 'UTF-8');
            $headersXml .= "<Cell ss:StyleID=\"Header\"><Data ss:Type=\"String\">{$cleanH}</Data></Cell>";
        }

        $rowsXml = "<Row ss:Height=\"24\">{$headersXml}</Row>\n";

        foreach ($rows as $row) {
            $rowCells = '';
            $colIdx = 0;
            foreach ($row as $cell) {
                $format = $columnFormats[$colIdx] ?? 'string';
                $colIdx++;

                if (is_numeric($cell) && $format === 'currency') {
                    $rowCells .= "<Cell ss:StyleID=\"Currency\"><Data ss:Type=\"Number\">{$cell}</Data></Cell>";
                } elseif (is_numeric($cell) && $format === 'number') {
                    $rowCells .= "<Cell ss:StyleID=\"Number\"><Data ss:Type=\"Number\">{$cell}</Data></Cell>";
                } else {
                    $cleanCell = htmlspecialchars((string) ($cell ?? ''), ENT_XML1, 'UTF-8');
                    $rowCells .= "<Cell ss:StyleID=\"Default\"><Data ss:Type=\"String\">{$cleanCell}</Data></Cell>";
                }
            }
            $rowsXml .= "<Row ss:Height=\"18\">{$rowCells}</Row>\n";
        }

        $sheetTitleClean = htmlspecialchars(substr($sheetTitle, 0, 31), ENT_XML1, 'UTF-8');

        $content = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
            ."<?mso-application progid=\"Excel.Sheet\"?>\n"
            ."<Workbook xmlns=\"urn:schemas-microsoft-com:office:spreadsheet\"\n"
            ." xmlns:o=\"urn:schemas-microsoft-com:office:office\"\n"
            ." xmlns:x=\"urn:schemas-microsoft-com:office:excel\"\n"
            ." xmlns:ss=\"urn:schemas-microsoft-com:office:spreadsheet\"\n"
            ." xmlns:html=\"http://www.w3.org/TR/REC-html40\">\n"
            ." <Styles>\n"
            ."  <Style ss:ID=\"Default\" ss:Name=\"Normal\">\n"
            ."   <Alignment ss:Vertical=\"Center\" ss:WrapText=\"1\"/>\n"
            ."   <Font ss:FontName=\"Segoe UI\" ss:Size=\"10\" ss:Color=\"#0F172A\"/>\n"
            ."   <Borders>\n"
            ."    <Border ss:Position=\"Bottom\" ss:LineStyle=\"Continuous\" ss:Weight=\"1\" ss:Color=\"#E2E8F0\"/>\n"
            ."    <Border ss:Position=\"Left\" ss:LineStyle=\"Continuous\" ss:Weight=\"1\" ss:Color=\"#E2E8F0\"/>\n"
            ."    <Border ss:Position=\"Right\" ss:LineStyle=\"Continuous\" ss:Weight=\"1\" ss:Color=\"#E2E8F0\"/>\n"
            ."    <Border ss:Position=\"Top\" ss:LineStyle=\"Continuous\" ss:Weight=\"1\" ss:Color=\"#E2E8F0\"/>\n"
            ."   </Borders>\n"
            ."  </Style>\n"
            ."  <Style ss:ID=\"Header\">\n"
            ."   <Alignment ss:Vertical=\"Center\" ss:Horizontal=\"Center\" ss:WrapText=\"1\"/>\n"
            ."   <Font ss:FontName=\"Segoe UI\" ss:Size=\"10\" ss:Bold=\"1\" ss:Color=\"#FFFFFF\"/>\n"
            ."   <Interior ss:Color=\"#0F172A\" ss:Pattern=\"Solid\"/>\n"
            ."   <Borders>\n"
            ."    <Border ss:Position=\"Bottom\" ss:LineStyle=\"Continuous\" ss:Weight=\"2\" ss:Color=\"#0284C7\"/>\n"
            ."   </Borders>\n"
            ."  </Style>\n"
            ."  <Style ss:ID=\"Currency\">\n"
            ."   <Alignment ss:Vertical=\"Center\" ss:Horizontal=\"Right\"/>\n"
            ."   <Font ss:FontName=\"Segoe UI\" ss:Size=\"10\" ss:Bold=\"1\" ss:Color=\"#0F172A\"/>\n"
            ."   <NumberFormat ss:Format=\"&quot;Rp&quot;\\ #,##0\"/>\n"
            ."   <Borders>\n"
            ."    <Border ss:Position=\"Bottom\" ss:LineStyle=\"Continuous\" ss:Weight=\"1\" ss:Color=\"#E2E8F0\"/>\n"
            ."    <Border ss:Position=\"Left\" ss:LineStyle=\"Continuous\" ss:Weight=\"1\" ss:Color=\"#E2E8F0\"/>\n"
            ."    <Border ss:Position=\"Right\" ss:LineStyle=\"Continuous\" ss:Weight=\"1\" ss:Color=\"#E2E8F0\"/>\n"
            ."    <Border ss:Position=\"Top\" ss:LineStyle=\"Continuous\" ss:Weight=\"1\" ss:Color=\"#E2E8F0\"/>\n"
            ."   </Borders>\n"
            ."  </Style>\n"
            ."  <Style ss:ID=\"Number\">\n"
            ."   <Alignment ss:Vertical=\"Center\" ss:Horizontal=\"Right\"/>\n"
            ."   <Font ss:FontName=\"Segoe UI\" ss:Size=\"10\" ss:Color=\"#0F172A\"/>\n"
            ."   <NumberFormat ss:Format=\"#,##0\"/>\n"
            ."   <Borders>\n"
            ."    <Border ss:Position=\"Bottom\" ss:LineStyle=\"Continuous\" ss:Weight=\"1\" ss:Color=\"#E2E8F0\"/>\n"
            ."    <Border ss:Position=\"Left\" ss:LineStyle=\"Continuous\" ss:Weight=\"1\" ss:Color=\"#E2E8F0\"/>\n"
            ."    <Border ss:Position=\"Right\" ss:LineStyle=\"Continuous\" ss:Weight=\"1\" ss:Color=\"#E2E8F0\"/>\n"
            ."    <Border ss:Position=\"Top\" ss:LineStyle=\"Continuous\" ss:Weight=\"1\" ss:Color=\"#E2E8F0\"/>\n"
            ."   </Borders>\n"
            ."  </Style>\n"
            ." </Styles>\n"
            ." <Worksheet ss:Name=\"{$sheetTitleClean}\">\n"
            ."  <Table>\n"
            .$rowsXml
            ."  </Table>\n"
            ." </Worksheet>\n"
            .'</Workbook>';

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0, no-cache, must-revalidate, proxy-revalidate',
        ]);
    }

    /**
     * Download CSV dengan UTF-8 BOM agar langsung terbaca rapi di Microsoft Excel.
     *
     * @param  array<string>  $headers
     * @param  array<array<mixed>>  $rows
     */
    public function downloadCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        if (! str_ends_with(strtolower($filename), '.csv')) {
            $filename .= '.csv';
        }

        return response()->streamDownload(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            // Tulis UTF-8 BOM untuk Microsoft Excel Windows
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, $headers, ';');

            foreach ($rows as $row) {
                fputcsv($handle, array_map(fn ($val) => (string) ($val ?? ''), $row), ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0, no-cache, must-revalidate, proxy-revalidate',
        ]);
    }

    /**
     * Parse file spreadsheet yang diunggah pengguna (Mendukung .xlsx, .csv, dan .xls XML).
     *
     * @return array<int, array<int, string>> Matriks baris dan kolom teks
     */
    public function parseUploadedFile(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if ($extension === 'xlsx') {
            return $this->parseXlsx($file->getRealPath());
        }

        if ($extension === 'csv' || $extension === 'txt') {
            return $this->parseCsv($file->getRealPath());
        }

        if ($extension === 'xls' || $extension === 'xml') {
            // Coba parse XML Spreadsheet 2003 terlebih dahulu
            $parsedXml = $this->parseXmlSpreadsheet($file->getRealPath());
            if (! empty($parsedXml)) {
                return $parsedXml;
            }

            return $this->parseCsv($file->getRealPath());
        }

        // Fallback default coba sebagai CSV
        return $this->parseCsv($file->getRealPath());
    }

    /**
     * Parse berkas CSV dengan auto-deteksi pemisah (, atau ;).
     *
     * @return array<int, array<int, string>>
     */
    protected function parseCsv(string $path): array
    {
        $rows = [];
        if (! file_exists($path)) {
            return $rows;
        }

        $rawContent = file_get_contents($path);
        if ($rawContent === false) {
            return $rows;
        }

        // Hapus UTF-8 BOM jika ada
        if (str_starts_with($rawContent, "\xEF\xBB\xBF")) {
            $rawContent = substr($rawContent, 3);
        }

        // Deteksi delimiter
        $firstLine = strtok($rawContent, "\r\n");
        $delimiter = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';

        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $rawContent);
        rewind($stream);

        while (($data = fgetcsv($stream, 0, $delimiter)) !== false) {
            // Abaikan baris kosong
            if (empty(array_filter($data, fn ($val) => trim((string) $val) !== ''))) {
                continue;
            }
            $rows[] = array_map(fn ($val) => trim((string) $val), $data);
        }

        fclose($stream);

        return $rows;
    }

    /**
     * Parse format XML Spreadsheet 2003 (.xls / .xml).
     *
     * @return array<int, array<int, string>>
     */
    protected function parseXmlSpreadsheet(string $path): array
    {
        $rows = [];
        $content = file_get_contents($path);
        if ($content === false || ! str_contains($content, '<Workbook')) {
            return $rows;
        }

        try {
            $xml = simplexml_load_string($content);
            if ($xml === false) {
                return $rows;
            }

            $namespaces = $xml->getNamespaces(true);
            $ss = $namespaces['ss'] ?? 'urn:schemas-microsoft-com:office:spreadsheet';

            foreach ($xml->xpath('//ss:Worksheet[1]//ss:Table//ss:Row') as $rowNode) {
                $rowCells = [];
                foreach ($rowNode->children($ss)->Cell as $cellNode) {
                    $dataNode = $cellNode->children($ss)->Data;
                    $rowCells[] = trim((string) $dataNode);
                }
                if (! empty(array_filter($rowCells, fn ($c) => $c !== ''))) {
                    $rows[] = $rowCells;
                }
            }
        } catch (\Throwable $e) {
            // Abaikan dan fallback
        }

        return $rows;
    }

    /**
     * Parse berkas OpenXML .xlsx murni menggunakan ZipArchive bawaan PHP.
     *
     * @return array<int, array<int, string>>
     */
    protected function parseXlsx(string $path): array
    {
        $rows = [];
        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            return $rows;
        }

        // 1. Ekstrak shared strings jika ada
        $sharedStrings = [];
        $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedStringsXml !== false) {
            try {
                $xmlStrings = simplexml_load_string($sharedStringsXml);
                if ($xmlStrings !== false) {
                    foreach ($xmlStrings->si as $si) {
                        if (isset($si->t)) {
                            $sharedStrings[] = (string) $si->t;
                        } elseif (isset($si->r)) {
                            $text = '';
                            foreach ($si->r as $r) {
                                $text .= (string) $r->t;
                            }
                            $sharedStrings[] = $text;
                        } else {
                            $sharedStrings[] = '';
                        }
                    }
                }
            } catch (\Throwable) {
            }
        }

        // 2. Ekstrak sheet1.xml
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXml === false) {
            // Coba cari nama sheet pertama apapun
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entryName = $zip->getNameIndex($i);
                if (str_starts_with($entryName, 'xl/worksheets/sheet') && str_ends_with($entryName, '.xml')) {
                    $sheetXml = $zip->getFromName($entryName);
                    break;
                }
            }
        }

        $zip->close();

        if ($sheetXml === false) {
            return $rows;
        }

        try {
            $xmlSheet = simplexml_load_string($sheetXml);
            if ($xmlSheet === false) {
                return $rows;
            }

            foreach ($xmlSheet->sheetData->row as $rowNode) {
                $rowCells = [];
                $lastColIndex = 0;

                foreach ($rowNode->c as $cellNode) {
                    $cellRef = (string) $cellNode['r']; // cth: A1, B2, C10
                    preg_match('/([A-Z]+)(\d+)/', $cellRef, $matches);
                    $colLetters = $matches[1] ?? 'A';
                    $colIndex = $this->letterToColumnIndex($colLetters);

                    // Isi kolom kosong di antara cell jika ada
                    while ($lastColIndex < $colIndex - 1) {
                        $rowCells[] = '';
                        $lastColIndex++;
                    }

                    $cellType = (string) $cellNode['t'];
                    $cellValue = (string) $cellNode->v;

                    if ($cellType === 's') {
                        // Shared string lookup
                        $strIndex = (int) $cellValue;
                        $value = $sharedStrings[$strIndex] ?? '';
                    } elseif ($cellType === 'inlineStr' && isset($cellNode->is->t)) {
                        $value = (string) $cellNode->is->t;
                    } else {
                        $value = $cellValue;
                    }

                    $rowCells[] = trim($value);
                    $lastColIndex = $colIndex;
                }

                if (! empty(array_filter($rowCells, fn ($c) => $c !== ''))) {
                    $rows[] = $rowCells;
                }
            }
        } catch (\Throwable $e) {
            // Abaikan kesalahan xml
        }

        return $rows;
    }

    /**
     * Konversi huruf kolom Excel (A, B, AA, AB) ke indeks integer 1-based.
     */
    protected function letterToColumnIndex(string $letter): int
    {
        $letter = strtoupper($letter);
        $length = strlen($letter);
        $index = 0;

        for ($i = 0; $i < $length; $i++) {
            $index *= 26;
            $index += ord($letter[$i]) - 64;
        }

        return $index;
    }

    /**
     * Bersihkan teks angka/anggaran dari format seperti "Rp 50.000.000,00" atau "50,000,000" menjadi float.
     */
    public function cleanNumber(mixed $val): float
    {
        if (is_numeric($val)) {
            return (float) $val;
        }

        if (empty($val)) {
            return 0.0;
        }

        $str = (string) $val;
        $clean = preg_replace('/[^0-9,.-]/', '', $str);

        if (str_contains($clean, ',') && ! str_contains($clean, '.')) {
            $clean = str_replace(',', '.', $clean);
        } elseif (str_contains($clean, '.') && str_contains($clean, ',')) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        } elseif (substr_count($clean, '.') > 1) {
            $clean = str_replace('.', '', $clean);
        }

        return (float) $clean;
    }

    /**
     * Resolusi nama Kabupaten/Kota Jawa Barat ke ID dan Nama Resmi.
     *
     * @return array{id: string, nama: string}|null
     */
    public function resolveKabupaten(?string $name): ?array
    {
        if (empty($name)) {
            return null;
        }

        $kabupatenMap = [
            '3201' => 'Kabupaten Bogor',
            '3202' => 'Kabupaten Sukabumi',
            '3203' => 'Kabupaten Cianjur',
            '3204' => 'Kabupaten Bandung',
            '3205' => 'Kabupaten Garut',
            '3206' => 'Kabupaten Tasikmalaya',
            '3207' => 'Kabupaten Ciamis',
            '3208' => 'Kabupaten Kuningan',
            '3209' => 'Kabupaten Cirebon',
            '3210' => 'Kabupaten Majalengka',
            '3211' => 'Kabupaten Sumedang',
            '3212' => 'Kabupaten Indramayu',
            '3213' => 'Kabupaten Subang',
            '3214' => 'Kabupaten Purwakarta',
            '3215' => 'Kabupaten Karawang',
            '3216' => 'Kabupaten Bekasi',
            '3217' => 'Kabupaten Bandung Barat',
            '3218' => 'Kabupaten Pangandaran',
            '3271' => 'Kota Bogor',
            '3272' => 'Kota Sukabumi',
            '3273' => 'Kota Bandung',
            '3274' => 'Kota Cirebon',
            '3275' => 'Kota Bekasi',
            '3276' => 'Kota Depok',
            '3277' => 'Kota Cimahi',
            '3278' => 'Kota Tasikmalaya',
            '3279' => 'Kota Banjar',
        ];

        $cleanSearch = strtolower(trim($name));
        $cleanSearch = str_replace(['kabupaten ', 'kab. ', 'kab ', 'kota '], '', $cleanSearch);

        // Exact match
        foreach ($kabupatenMap as $id => $namaResmi) {
            $baseNama = strtolower(str_replace(['Kabupaten ', 'Kota '], '', $namaResmi));
            if ($baseNama === $cleanSearch) {
                return ['id' => (string) $id, 'nama' => $namaResmi];
            }
        }

        // Fuzzy match
        foreach ($kabupatenMap as $id => $namaResmi) {
            $baseNama = strtolower(str_replace(['Kabupaten ', 'Kota '], '', $namaResmi));
            if (str_contains($cleanSearch, $baseNama) || str_contains($baseNama, $cleanSearch)) {
                return ['id' => (string) $id, 'nama' => $namaResmi];
            }
        }

        return null;
    }
}
