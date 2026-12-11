<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RkaParserService
{
    public const TARGET_REKENING = [
        '5.1.02.01.001.00039',
        '5.1.02.01.001.00040',
    ];

    /**
     * Parse an uploaded Excel file (supports both MASTER.xlsx tabular format and RKA Belanja format).
     *
     * @return array<int, array>
     */
    public function parseMany(string $filePath, string $originalFilename = ''): array
    {
        $reader = IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $filename = $originalFilename ?: basename($filePath);

        $masterColumns = $this->detectMasterColumns($sheet);
        if ($masterColumns !== null) {
            return $this->parseMasterFormat($sheet, $masterColumns, $filename);
        }

        $single = $this->parseRkaFormat($sheet, $filename);

        return empty($single['items']) ? [] : [$single];
    }

    public function parse(string $filePath, string $originalFilename = ''): array
    {
        $entries = $this->parseMany($filePath, $originalFilename);
        if (!empty($entries)) {
            return $entries[0];
        }

        return [
            'filename' => $originalFilename ?: basename($filePath),
            'tahun' => '2027',
            'opd' => 'OPD Tidak Diketahui',
            'sub_kegiatan_kode' => '',
            'sub_kegiatan_nama' => 'Sub Kegiatan Tidak Diketahui',
            'items' => [],
            'total' => 0.0,
        ];
    }

    /**
     * Detect if row 1 is a MASTER.xlsx header row and return column letters.
     *
     * @return array<string, string>|null
     */
    private function detectMasterColumns(Worksheet $sheet): ?array
    {
        $highestCol = $sheet->getHighestColumn();
        $headerRow = $sheet->rangeToArray("A1:{$highestCol}1", null, true, false, true)[1] ?? [];

        $map = [];
        foreach ($headerRow as $col => $val) {
            $norm = mb_strtolower(trim((string) $val));
            if ($norm !== '') {
                $map[$norm] = $col;
            }
        }

        if (
            isset($map['unit'], $map['sub kegiatan'], $map['akun'], $map['jumlah (rp)'])
        ) {
            return [
                'unit' => $map['unit'],
                'kode_sub' => $map['kode sub kegiatan'] ?? null,
                'sub_kegiatan' => $map['sub kegiatan'],
                'kode_akun' => $map['kode akun'] ?? null,
                'akun' => $map['akun'],
                'jumlah' => $map['jumlah (rp)'],
            ];
        }

        return null;
    }

    /**
     * @param  array<string, string|null>  $cols
     * @return array<int, array>
     */
    private function parseMasterFormat(Worksheet $sheet, array $cols, string $filename): array
    {
        $highestRow = $sheet->getHighestRow();
        $grouped = [];

        for ($r = 2; $r <= $highestRow; $r++) {
            $opd = trim((string) $sheet->getCell($cols['unit'] . $r)->getValue());
            $subNama = trim(preg_replace('/\s+/', ' ', (string) $sheet->getCell($cols['sub_kegiatan'] . $r)->getValue()));
            $subKode = $cols['kode_sub'] ? trim((string) $sheet->getCell($cols['kode_sub'] . $r)->getValue()) : '';
            $kodeAkun = $cols['kode_akun'] ? trim((string) $sheet->getCell($cols['kode_akun'] . $r)->getValue()) : '';
            $bentuk = trim(preg_replace('/\s+/', ' ', (string) $sheet->getCell($cols['akun'] . $r)->getValue()));
            $jumlah = $this->parseNumeric($sheet->getCell($cols['jumlah'] . $r)->getValue());

            if ($opd === '' && $subNama === '' && $bentuk === '') {
                continue;
            }

            if ($cols['kode_akun'] !== null && !in_array($kodeAkun, self::TARGET_REKENING, true)) {
                continue;
            }

            $groupKey = mb_strtolower($opd) . '|' . ($subKode !== '' ? mb_strtolower($subKode) : mb_strtolower($subNama));

            if (!isset($grouped[$groupKey])) {
                $grouped[$groupKey] = [
                    'filename' => $filename,
                    'tahun' => '2027',
                    'opd' => $opd !== '' ? $opd : 'OPD Tidak Diketahui',
                    'sub_kegiatan_kode' => $subKode,
                    'sub_kegiatan_nama' => $subNama !== '' ? $subNama : 'Sub Kegiatan Tidak Diketahui',
                    'items' => [],
                    'total' => 0.0,
                ];
            }

            $grouped[$groupKey]['items'][] = [
                'rekening' => $kodeAkun,
                'bentuk' => $bentuk,
                'jumlah' => $jumlah,
            ];
            $grouped[$groupKey]['total'] += $jumlah;
        }

        return array_values($grouped);
    }

    private function parseRkaFormat(Worksheet $sheet, string $filename): array
    {
        $tahun = $this->extractTahun($sheet);
        $opd = $this->extractOpd($sheet);
        [$subKode, $subNama] = $this->extractSubKegiatan($sheet);
        $items = $this->extractItems($sheet);

        $total = array_reduce($items, fn (float $carry, array $item) => $carry + $item['jumlah'], 0.0);

        return [
            'filename' => $filename,
            'tahun' => $tahun,
            'opd' => $opd,
            'sub_kegiatan_kode' => $subKode,
            'sub_kegiatan_nama' => $subNama,
            'items' => $items,
            'total' => $total,
        ];
    }

    private function extractTahun(Worksheet $sheet): string
    {
        $highestRow = min(10, $sheet->getHighestRow());
        for ($r = 1; $r <= $highestRow; $r++) {
            $val = trim((string) $sheet->getCell("A{$r}")->getValue());
            if (preg_match('/Tahun\s+Anggaran\s+(\d{4})/i', $val, $m)) {
                return $m[1];
            }
        }

        return '2027';
    }

    private function extractOpd(Worksheet $sheet): string
    {
        $highestRow = $sheet->getHighestRow();

        for ($r = 1; $r <= min(25, $highestRow); $r++) {
            $label = trim((string) $sheet->getCell("A{$r}")->getValue());
            if (in_array(mb_strtolower($label), ['organisasi', 'unit organisasi'], true)) {
                $val = trim((string) $sheet->getCell("C{$r}")->getValue());
                if ($val !== '') {
                    $cleaned = preg_replace('/^[\d.]+\s+/', '', $val);
                    if ($cleaned !== '') {
                        return trim($cleaned);
                    }
                }
            }
        }

        for ($r = 1; $r <= $highestRow; $r++) {
            $val = trim((string) $sheet->getCell("E{$r}")->getValue());
            if ($val !== '' && preg_match('/^(?:Plt\.|Plh\.|Pj\.)?\s*(?:Kepala|Sekretaris|Camat|Direktur)\s+(.+)$/i', $val, $m)) {
                if (stripos($val, 'Sekretaris DPRD') !== false) {
                    return 'Sekretariat DPRD';
                }
                return trim($m[1]);
            }
        }

        return 'OPD Tidak Diketahui';
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function extractSubKegiatan(Worksheet $sheet): array
    {
        $highestRow = min(30, $sheet->getHighestRow());
        for ($r = 1; $r <= $highestRow; $r++) {
            $label = trim((string) $sheet->getCell("A{$r}")->getValue());
            if (mb_strtolower($label) === 'sub kegiatan') {
                $val = trim((string) $sheet->getCell("C{$r}")->getValue());
                if (preg_match('/^([\d.]+)\s+(.+)$/s', $val, $m)) {
                    return [trim($m[1]), trim(preg_replace('/\s+/', ' ', $m[2]))];
                }
                return ['', trim(preg_replace('/\s+/', ' ', $val))];
            }
        }

        return ['', 'Sub Kegiatan Tidak Diketahui'];
    }

    private function extractItems(Worksheet $sheet): array
    {
        $items = [];
        $highestRow = $sheet->getHighestRow();
        $currentRekening = null;

        for ($r = 1; $r <= $highestRow; $r++) {
            $colA = trim((string) $sheet->getCell("A{$r}")->getValue());
            $colB = (string) $sheet->getCell("B{$r}")->getValue();
            $colG = $sheet->getCell("G{$r}")->getValue();

            if ($colA !== '') {
                $currentRekening = in_array($colA, self::TARGET_REKENING, true) ? $colA : null;
                continue;
            }

            if ($currentRekening === null) {
                continue;
            }

            $firstLine = trim(strtok($colB, "\r\n") ?: '');
            if (preg_match('/^\[\s*#\s*\]\s*(.+)$/u', $firstLine, $m)) {
                $bentuk = trim($m[1]);
                $jumlah = $this->parseNumeric($colG);
                $items[] = [
                    'rekening' => $currentRekening,
                    'bentuk' => $bentuk,
                    'jumlah' => $jumlah,
                ];
            }
        }

        return $items;
    }

    private function parseNumeric(mixed $value): float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        $str = trim((string) $value);
        if ($str === '') {
            return 0.0;
        }

        if (preg_match('/^-?\d+(\.\d+)?$/', $str)) {
            return (float) $str;
        }

        $cleaned = preg_replace('/[^\d.,-]/', '', $str) ?? '0';
        if (str_contains($cleaned, ',') && str_contains($cleaned, '.')) {
            $cleaned = str_replace('.', '', $cleaned);
            $cleaned = str_replace(',', '.', $cleaned);
        } elseif (str_contains($cleaned, ',')) {
            $cleaned = str_replace(',', '.', $cleaned);
        }

        return (float) $cleaned;
    }
}
