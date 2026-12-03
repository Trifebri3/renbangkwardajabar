<?php

namespace App\Services\Renbang;

use App\Services\ExcelSpreadsheetService;
use Illuminate\Http\UploadedFile;

class DataProcessingService
{
    public function __construct(
        protected ExcelSpreadsheetService $spreadsheetService
    ) {}

    /**
     * Ekstrak kolom dan baris dari file Excel, CSV, atau PDF.
     *
     * @return array{columns: list<string>, rows: list<array<string, mixed>>, source_type: string, warnings: list<string>}
     */
    public function ingestUploadedFile(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $warnings = [];

        if ($ext === 'pdf') {
            $extracted = $this->extractTextRowsFromPdf($file->getRealPath());
            if (empty($extracted)) {
                $warnings[] = 'PDF berbasis gambar atau terenkripsi tidak memiliki lapisan teks yang dapat diekstrak secara otomatis. Anda dapat menambahkan baris data secara manual.';
            }

            return [
                'columns' => ['baris_ke', 'konten_ekstrak'],
                'rows' => $extracted,
                'source_type' => 'pdf',
                'warnings' => $warnings,
            ];
        }

        $rawRows = $this->spreadsheetService->parseUploadedFile($file);
        if (empty($rawRows)) {
            return [
                'columns' => [],
                'rows' => [],
                'source_type' => $ext === 'csv' ? 'csv' : 'excel',
                'warnings' => ['Berkas tidak berisi baris data yang dapat dibaca.'],
            ];
        }

        $headerRow = array_shift($rawRows);
        $columns = [];
        foreach ($headerRow as $idx => $colName) {
            $clean = trim((string) $colName);
            $columns[] = $clean !== '' ? $clean : 'kolom_'.($idx + 1);
        }

        // Pastikan nama kolom unik
        $uniqueCols = [];
        $seen = [];
        foreach ($columns as $col) {
            if (isset($seen[$col])) {
                $seen[$col]++;
                $uniqueCols[] = $col.'_'.$seen[$col];
            } else {
                $seen[$col] = 1;
                $uniqueCols[] = $col;
            }
        }

        $rows = [];
        foreach ($rawRows as $rawRow) {
            $assoc = [];
            $hasContent = false;
            foreach ($uniqueCols as $idx => $col) {
                $val = $rawRow[$idx] ?? null;
                $valStr = is_string($val) ? trim($val) : $val;
                if ($valStr !== null && $valStr !== '') {
                    $hasContent = true;
                }
                $assoc[$col] = $valStr === '' ? null : $valStr;
            }
            if ($hasContent) {
                $rows[] = $assoc;
            }
        }

        return [
            'columns' => $uniqueCols,
            'rows' => $rows,
            'source_type' => $ext === 'csv' ? 'csv' : 'excel',
            'warnings' => $warnings,
        ];
    }

    /**
     * Parse input data manual berbentuk teks CSV/tab-separated.
     *
     * @return array{columns: list<string>, rows: list<array<string, mixed>>}
     */
    public function parseManualText(string $rawText): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($rawText)) ?: [];
        $lines = array_values(array_filter($lines, fn (string $l): bool => trim($l) !== ''));

        if (empty($lines)) {
            return ['columns' => [], 'rows' => []];
        }

        $firstLine = $lines[0];
        $delimiter = str_contains($firstLine, "\t") ? "\t" : (substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',');

        $header = str_getcsv(array_shift($lines), $delimiter);
        $columns = [];
        foreach ($header as $idx => $col) {
            $clean = trim((string) $col);
            $columns[] = $clean !== '' ? $clean : 'kolom_'.($idx + 1);
        }

        $rows = [];
        foreach ($lines as $line) {
            $vals = str_getcsv($line, $delimiter);
            $assoc = [];
            foreach ($columns as $idx => $col) {
                $val = isset($vals[$idx]) ? trim((string) $vals[$idx]) : null;
                $assoc[$col] = $val === '' ? null : $val;
            }
            $rows[] = $assoc;
        }

        return ['columns' => $columns, 'rows' => $rows];
    }

    /**
     * Evaluasi kualitas data secara menyeluruh (kelengkapan, validitas, konsistensi, duplikasi, data dictionary).
     *
     * @param  list<string>  $columns
     * @param  list<array<string, mixed>>  $rows
     * @return array<string, mixed>
     */
    public function assessQuality(array $columns, array $rows): array
    {
        $rowCount = count($rows);
        $colCount = count($columns);
        $totalCells = $rowCount * $colCount;

        if ($totalCells === 0) {
            return [
                'row_count' => $rowCount,
                'column_count' => $colCount,
                'missing_count' => 0,
                'duplicate_count' => 0,
                'completeness_percent' => 0.0,
                'consistency_percent' => 0.0,
                'validity_percent' => 0.0,
                'quality_score' => 0.0,
                'data_dictionary' => [],
                'issues' => ['Dataset belum memiliki baris data atau kolom.'],
            ];
        }

        $missingCount = 0;
        $columnValues = [];
        foreach ($columns as $col) {
            $columnValues[$col] = [];
        }

        $fingerprints = [];
        $duplicateCount = 0;

        foreach ($rows as $row) {
            $fp = md5(json_encode($row));
            if (isset($fingerprints[$fp])) {
                $duplicateCount++;
            } else {
                $fingerprints[$fp] = true;
            }

            foreach ($columns as $col) {
                $val = $row[$col] ?? null;
                if ($val === null || (is_string($val) && trim($val) === '')) {
                    $missingCount++;
                } else {
                    $columnValues[$col][] = $val;
                }
            }
        }

        $dataDictionary = [];
        $consistentCells = 0;
        $nonMissingCells = $totalCells - $missingCount;
        $issues = [];

        foreach ($columns as $col) {
            $vals = $columnValues[$col];
            $numericMatches = 0;
            $dateMatches = 0;

            foreach ($vals as $v) {
                if ($this->isNumericLike($v)) {
                    $numericMatches++;
                }
                if ($this->isDateLike($v)) {
                    $dateMatches++;
                }
            }

            $filledCount = count($vals);
            $inferredType = 'text';
            if ($filledCount > 0 && ($numericMatches / $filledCount) >= 0.8) {
                $inferredType = 'numeric';
                $consistentCells += $numericMatches;
            } elseif ($filledCount > 0 && ($dateMatches / $filledCount) >= 0.8) {
                $inferredType = 'date';
                $consistentCells += $dateMatches;
            } else {
                $consistentCells += $filledCount;
            }

            $uniqueCount = count(array_unique(array_map('strval', $vals)));
            $colMissing = $rowCount - $filledCount;

            if ($colMissing > 0) {
                $issues[] = "Kolom \"{$col}\" memiliki {$colMissing} nilai kosong (missing value).";
            }
            if ($inferredType === 'numeric' && $numericMatches < $filledCount) {
                $invalidNum = $filledCount - $numericMatches;
                $issues[] = "Kolom numerik \"{$col}\" memiliki {$invalidNum} nilai dengan format tidak konsisten.";
            }

            $dataDictionary[] = [
                'column' => $col,
                'type' => $inferredType,
                'filled_count' => $filledCount,
                'missing_count' => $colMissing,
                'unique_count' => $uniqueCount,
                'sample' => array_slice(array_values(array_unique(array_map('strval', $vals))), 0, 3),
            ];
        }

        if ($duplicateCount > 0) {
            $issues[] = "Ditemukan {$duplicateCount} baris duplikat identik.";
        }

        $completeness = round((($totalCells - $missingCount) / $totalCells) * 100, 1);
        $consistency = $nonMissingCells > 0 ? round(($consistentCells / $nonMissingCells) * 100, 1) : 0.0;
        $uniqueness = $rowCount > 0 ? round((($rowCount - $duplicateCount) / $rowCount) * 100, 1) : 0.0;
        $qualityScore = round(($completeness * 0.45) + ($consistency * 0.35) + ($uniqueness * 0.20), 1);

        return [
            'row_count' => $rowCount,
            'column_count' => $colCount,
            'missing_count' => $missingCount,
            'duplicate_count' => $duplicateCount,
            'completeness_percent' => $completeness,
            'consistency_percent' => $consistency,
            'validity_percent' => $uniqueness,
            'quality_score' => $qualityScore,
            'data_dictionary' => $dataDictionary,
            'issues' => $issues,
        ];
    }

    /**
     * Bersihkan, validasi, dan standardisasi baris dataset.
     *
     * @param  list<string>  $columns
     * @param  list<array<string, mixed>>  $rows
     * @param  array<string, bool>  $options
     * @return array{columns: list<string>, rows: list<array<string, mixed>>, processing_log: list<string>}
     */
    public function cleanAndStandardize(array $columns, array $rows, array $options = []): array
    {
        $removeDuplicates = $options['remove_duplicates'] ?? true;
        $trimWhitespace = $options['trim_whitespace'] ?? true;
        $standardizeNumbers = $options['standardize_numbers'] ?? true;
        $dropEmptyRows = $options['drop_empty_rows'] ?? true;
        $fillMissingNumericZero = $options['fill_missing_numeric_zero'] ?? false;

        $log = [];
        $qualityBefore = $this->assessQuality($columns, $rows);
        $numericCols = collect($qualityBefore['data_dictionary'])
            ->where('type', 'numeric')
            ->pluck('column')
            ->all();

        $cleaned = [];
        $seen = [];
        $removedDuplicates = 0;
        $droppedEmpty = 0;
        $standardizedNumCount = 0;
        $filledMissing = 0;

        foreach ($rows as $row) {
            $newRow = [];
            $nonEmpty = 0;

            foreach ($columns as $col) {
                $val = $row[$col] ?? null;

                if (is_string($val) && $trimWhitespace) {
                    $val = preg_replace('/\s+/', ' ', trim($val));
                }

                if ($val === '') {
                    $val = null;
                }

                if ($val !== null && $standardizeNumbers && in_array($col, $numericCols, true) && $this->isNumericLike($val)) {
                    $numVal = $this->spreadsheetService->cleanNumber($val);
                    if ((string) $val !== (string) $numVal) {
                        $standardizedNumCount++;
                    }
                    $val = $numVal;
                }

                if ($val === null && $fillMissingNumericZero && in_array($col, $numericCols, true)) {
                    $val = 0;
                    $filledMissing++;
                }

                if ($val !== null) {
                    $nonEmpty++;
                }

                $newRow[$col] = $val;
            }

            if ($dropEmptyRows && $nonEmpty === 0) {
                $droppedEmpty++;

                continue;
            }

            $fp = md5(json_encode($newRow));
            if ($removeDuplicates && isset($seen[$fp])) {
                $removedDuplicates++;

                continue;
            }
            $seen[$fp] = true;

            $cleaned[] = $newRow;
        }

        if ($trimWhitespace) {
            $log[] = 'Pemangkasan spasi berlebih (whitespace normalization) diterapkan pada seluruh sel teks.';
        }
        if ($removedDuplicates > 0) {
            $log[] = "Menghapus {$removedDuplicates} baris duplikat.";
        }
        if ($droppedEmpty > 0) {
            $log[] = "Menghapus {$droppedEmpty} baris kosong.";
        }
        if ($standardizedNumCount > 0) {
            $log[] = "Menstandarisasi {$standardizedNumCount} nilai angka/mata uang ke format numerik baku.";
        }
        if ($filledMissing > 0) {
            $log[] = "Mengisi {$filledMissing} sel numerik kosong dengan nilai 0.";
        }
        if (empty($log)) {
            $log[] = 'Validasi selesai: seluruh baris telah sesuai standar format.';
        }

        return [
            'columns' => $columns,
            'rows' => $cleaned,
            'processing_log' => $log,
        ];
    }

    protected function isNumericLike(mixed $value): bool
    {
        if (is_int($value) || is_float($value)) {
            return true;
        }

        if (! is_string($value)) {
            return false;
        }

        $clean = trim(str_ireplace(['Rp', 'IDR', '%', ' '], '', $value));
        if ($clean === '') {
            return false;
        }

        return (bool) preg_match('/^-?\d{1,3}([.,]\d{3})*([.,]\d+)?$|^-?\d+([.,]\d+)?$/', $clean);
    }

    protected function isDateLike(mixed $value): bool
    {
        if (! is_string($value)) {
            return false;
        }

        $trimmed = trim($value);

        return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$|^\d{2}\/\d{2}\/\d{4}$|^\d{2}-\d{2}-\d{4}$/', $trimmed);
    }

    /**
     * Ekstraksi baris teks dasar dari berkas PDF non-enkripsi menggunakan native PHP.
     *
     * @return list<array<string, mixed>>
     */
    protected function extractTextRowsFromPdf(string $path): array
    {
        $content = @file_get_contents($path);
        if ($content === false) {
            return [];
        }

        $texts = [];
        if (preg_match_all('/\(([^()]{3,200})\)\s*Tj/i', $content, $matches)) {
            foreach ($matches[1] as $match) {
                $clean = trim(preg_replace('/[^\x20-\x7E]/', ' ', $match) ?? '');
                if (strlen($clean) >= 3) {
                    $texts[] = $clean;
                }
            }
        }

        $rows = [];
        foreach (array_slice(array_values(array_unique($texts)), 0, 200) as $idx => $line) {
            $rows[] = [
                'baris_ke' => $idx + 1,
                'konten_ekstrak' => $line,
            ];
        }

        return $rows;
    }
}
