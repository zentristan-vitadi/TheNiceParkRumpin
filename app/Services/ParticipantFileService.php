<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use SimpleXMLElement;
use ZipArchive;

class ParticipantFileService
{
    /**
     * Parse and validate participant file (CSV or XLSX).
     *
     * @return array{
     *     participants: list<array{no: int, name: string, role: string}>,
     *     count: int
     * }
     *
     * @throws ValidationException
     */
    public function parseAndValidate(UploadedFile|string $file): array
    {
        $filePath = $file instanceof UploadedFile ? $file->getRealPath() : $file;
        $extension = strtolower($file instanceof UploadedFile ? $file->getClientOriginalExtension() : pathinfo($file, PATHINFO_EXTENSION));

        $rawRows = match ($extension) {
            'xlsx' => $this->parseXlsx($filePath),
            default => $this->parseCsv($filePath),
        };

        return $this->validateRows($rawRows);
    }

    /**
     * Parse CSV file into 2D array of string cells.
     *
     * @return list<list<string>>
     */
    protected function parseCsv(string $filePath): array
    {
        $rows = [];
        $handle = fopen($filePath, 'r');

        if ($handle === false) {
            throw ValidationException::withMessages([
                'participant_file' => 'Gagal membuka file peserta. Pastikan format file valid.',
            ]);
        }

        // Detect separator using first non-empty line
        $firstLine = fgets($handle);
        rewind($handle);

        $delimiter = ',';
        if ($firstLine !== false) {
            // Strip UTF-8 BOM if present
            $firstLine = preg_replace('/^\xEF\xBB\xBF/', '', $firstLine);
            $semicolons = substr_count($firstLine, ';');
            $commas = substr_count($firstLine, ',');
            $tabs = substr_count($firstLine, "\t");

            if ($semicolons > $commas && $semicolons > $tabs) {
                $delimiter = ';';
            } elseif ($tabs > $commas && $tabs > $semicolons) {
                $delimiter = "\t";
            }
        }

        $lineIndex = 0;
        while (($data = fgetcsv($handle, 2048, $delimiter)) !== false) {
            $lineIndex++;
            if ($lineIndex === 1 && isset($data[0])) {
                $data[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $data[0]);
            }

            // Skip entirely empty rows
            $cleanRow = array_map(fn ($cell) => trim((string) $cell), $data);
            if (count(array_filter($cleanRow, fn ($c) => $c !== '')) === 0) {
                continue;
            }

            $rows[] = $cleanRow;
        }

        fclose($handle);

        return $rows;
    }

    /**
     * Parse XLSX using native ZipArchive + SimpleXMLElement.
     *
     * @return list<list<string>>
     */
    protected function parseXlsx(string $filePath): array
    {
        $zip = new ZipArchive;
        if ($zip->open($filePath) !== true) {
            throw ValidationException::withMessages([
                'participant_file' => 'Gagal membaca file Excel (.xlsx). Pastikan file tidak rusak.',
            ]);
        }

        // 1. Read shared strings if present
        $sharedStrings = [];
        $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedStringsXml !== false) {
            $xml = @simplexml_load_string($sharedStringsXml);
            if ($xml !== false) {
                foreach ($xml->si as $item) {
                    if (isset($item->t)) {
                        $sharedStrings[] = (string) $item->t;
                    } elseif (isset($item->r)) {
                        $text = '';
                        foreach ($item->r as $r) {
                            $text .= (string) $r->t;
                        }
                        $sharedStrings[] = $text;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        // 2. Read sheet1.xml
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            throw ValidationException::withMessages([
                'participant_file' => 'Sheet 1 tidak ditemukan dalam file Excel.',
            ]);
        }

        $xml = @simplexml_load_string($sheetXml);
        if ($xml === false || ! isset($xml->sheetData)) {
            throw ValidationException::withMessages([
                'participant_file' => 'Format file Excel tidak valid.',
            ]);
        }

        $rows = [];
        foreach ($xml->sheetData->row as $row) {
            $rowCells = [];
            foreach ($row->c as $c) {
                $type = (string) $c['t'];
                $val = isset($c->v) ? (string) $c->v : '';

                if ($type === 's' && isset($sharedStrings[(int) $val])) {
                    $rowCells[] = trim($sharedStrings[(int) $val]);
                } elseif ($type === 'inlineStr' && isset($c->is->t)) {
                    $rowCells[] = trim((string) $c->is->t);
                } else {
                    $rowCells[] = trim($val);
                }
            }

            if (count(array_filter($rowCells, fn ($c) => $c !== '')) > 0) {
                $rows[] = $rowCells;
            }
        }

        return $rows;
    }

    /**
     * Validate raw rows into normalized participants list.
     *
     * @param  list<list<string>>  $rows
     * @return array{
     *     participants: list<array{no: int, name: string, role: string}>,
     *     count: int
     * }
     *
     * @throws ValidationException
     */
    protected function validateRows(array $rows): array
    {
        if (empty($rows)) {
            throw ValidationException::withMessages([
                'participant_file' => 'File peserta kosong atau tidak memiliki data.',
            ]);
        }

        // Detect if first row is header
        $firstRow = $rows[0];
        $isHeader = false;
        foreach ($firstRow as $cell) {
            $lower = strtolower(trim($cell));
            if (in_array($lower, ['no', 'nomor', 'nama', 'name', 'nama lengkap', 'peran', 'role', 'jabatan', 'kategori'])) {
                $isHeader = true;
                break;
            }
        }

        $dataRows = $isHeader ? array_slice($rows, 1) : $rows;

        if (empty($dataRows)) {
            throw ValidationException::withMessages([
                'participant_file' => 'File tidak memiliki data baris peserta setelah header.',
            ]);
        }

        $maxAllowed = (int) config('park.max_participants', 500);
        if (count($dataRows) > $maxAllowed) {
            throw ValidationException::withMessages([
                'participant_file' => 'Jumlah peserta dalam file ('.count($dataRows).") melebihi batas maksimal ({$maxAllowed} peserta).",
            ]);
        }

        $allowedRoles = ['siswa', 'guru', 'pendamping'];
        $roleMap = [
            'siswa' => 'Siswa',
            'murid' => 'Siswa',
            'pelajar' => 'Siswa',
            'guru' => 'Guru',
            'pengajar' => 'Guru',
            'pendamping' => 'Pendamping',
            'wali' => 'Pendamping',
            'orang tua' => 'Pendamping',
        ];

        $errors = [];
        $seenNames = [];
        $participants = [];
        $lineOffset = $isHeader ? 2 : 1;

        foreach ($dataRows as $idx => $row) {
            $lineNumber = $idx + $lineOffset;

            // Depending on column count:
            // 3 cols: [No, Name, Role]
            // 2 cols: [Name, Role]
            $name = '';
            $roleRaw = '';

            if (count($row) >= 3) {
                $name = trim($row[1]);
                $roleRaw = trim($row[2]);
            } elseif (count($row) === 2) {
                $name = trim($row[0]);
                $roleRaw = trim($row[1]);
            } else {
                $name = trim($row[0] ?? '');
            }

            // 1. Name validation
            if ($name === '') {
                $errors[] = "Baris {$lineNumber}: Nama peserta tidak boleh kosong.";

                continue;
            }

            if (mb_strlen($name) < 2) {
                $errors[] = "Baris {$lineNumber}: Nama peserta '{$name}' terlalu pendek (minimal 2 karakter).";

                continue;
            }

            $normalizedKey = mb_strtolower($name);
            if (isset($seenNames[$normalizedKey])) {
                $prevLine = $seenNames[$normalizedKey];
                $errors[] = "Baris {$lineNumber}: Duplikasi nama peserta '{$name}' (sudah terdaftar pada baris {$prevLine}).";

                continue;
            }
            $seenNames[$normalizedKey] = $lineNumber;

            // 2. Role validation
            $roleKey = mb_strtolower($roleRaw);
            if ($roleKey === '' || ! isset($roleMap[$roleKey])) {
                $validList = implode(', ', array_unique(array_values($roleMap)));
                $errors[] = "Baris {$lineNumber}: Peran '{$roleRaw}' tidak valid. Pilihan yang diperbolehkan: {$validList}.";

                continue;
            }

            $role = $roleMap[$roleKey];

            $participants[] = [
                'no' => count($participants) + 1,
                'name' => $name,
                'role' => $role,
            ];
        }

        if (! empty($errors)) {
            // Limit shown errors to first 10 for clarity
            $displayErrors = array_slice($errors, 0, 10);
            if (count($errors) > 10) {
                $remaining = count($errors) - 10;
                $displayErrors[] = "... dan {$remaining} kesalahan lainnya.";
            }

            throw ValidationException::withMessages([
                'participant_file' => implode(' | ', $displayErrors),
            ]);
        }

        return [
            'participants' => $participants,
            'count' => count($participants),
        ];
    }

    /**
     * Generate sample CSV template content.
     */
    public function generateTemplateCsv(): string
    {
        $rows = [
            ['No', 'Nama Lengkap', 'Peran'],
            ['1', 'Ahmad Pratama', 'Siswa'],
            ['2', 'Siti Nurhaliza', 'Siswa'],
            ['3', 'Budi Santoso', 'Guru'],
            ['4', 'Dewi Lestari', 'Pendamping'],
        ];

        $output = fopen('php://temp', 'r+');
        // Add UTF-8 BOM so Excel opens it with proper encoding
        fwrite($output, "\xEF\xBB\xBF");

        foreach ($rows as $row) {
            fputcsv($output, $row);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv ?: '';
    }

    /**
     * Export participants list to CSV format.
     *
     * @param  list<array{no?: int, name: string, role: string}>  $participants
     */
    public function exportToCsv(array $participants): string
    {
        $output = fopen('php://temp', 'r+');
        fwrite($output, "\xEF\xBB\xBF");

        fputcsv($output, ['No', 'Nama Lengkap', 'Peran']);

        foreach ($participants as $idx => $p) {
            fputcsv($output, [
                $p['no'] ?? ($idx + 1),
                $p['name'] ?? '',
                $p['role'] ?? '',
            ]);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv ?: '';
    }
}
