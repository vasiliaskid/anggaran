<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LampiranExporterService
{
    private const NUMBER_FORMAT_RP = '_-* #,##0_-;\-* #,##0_-;_-* "-"_-;_-@_-';

    public function exportExcel(array $groupedData): string
    {
        $templatePath = storage_path('app/templates/lampiran-xi.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();

        // Update Tahun Anggaran on A1 if needed
        $tahun = $groupedData['tahun'] ?? '2027';
        $title = (string) $sheet->getCell('A1')->getValue();
        $title = preg_replace('/TAHUN ANGGARAN\s+\d{4}/i', "TAHUN ANGGARAN {$tahun}", $title);
        $sheet->setCellValue('A1', $title);

        // Unmerge any merged cells at row >= 4
        foreach ($sheet->getMergeCells() as $mergeRange) {
            if (preg_match('/^[A-Z]+(\d+):/', $mergeRange, $m) && (int) $m[1] >= 4) {
                $sheet->unmergeCells($mergeRange);
            }
        }

        // Remove template body rows (4..highestRow)
        $highestRow = $sheet->getHighestRow();
        if ($highestRow >= 4) {
            $sheet->removeRow(4, $highestRow - 3);
        }

        $row = 4;
        foreach ($groupedData['opds'] as $opdGroup) {
            // OPD Row
            $sheet->mergeCells("B{$row}:C{$row}");
            $sheet->setCellValue("B{$row}", $opdGroup['opd']);
            $this->styleOpdRow($sheet, $row);
            $row++;

            foreach ($opdGroup['sub_kegiatans'] as $sub) {
                // Sub Kegiatan Row
                $subText = 'Sub Kegiatan : ' . $sub['sub_kegiatan_nama'];
                $sheet->mergeCells("B{$row}:C{$row}");
                $sheet->setCellValue("B{$row}", $subText);
                $sheet->setCellValue("E{$row}", (float) $sub['total']);
                $this->styleSubKegiatanRow($sheet, $row, $subText);
                $row++;

                // Item Rows
                foreach ($sub['items'] as $idx => $item) {
                    $sheet->setCellValue("A{$row}", $idx + 1);
                    $sheet->setCellValue("B{$row}", null);
                    $sheet->setCellValue("C{$row}", null);
                    $sheet->setCellValue("D{$row}", $item['bentuk']);
                    $sheet->setCellValue("E{$row}", (float) $item['jumlah']);
                    $this->styleItemRow($sheet, $row, $item['bentuk']);
                    $row++;
                }
            }
        }

        $tempDir = storage_path('app/temp');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0775, true);
        }

        $outPath = $tempDir . '/lampiran-xi-' . uniqid() . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($outPath);

        return $outPath;
    }

    public function exportPdf(array $groupedData)
    {
        return Pdf::loadView('exports.lampiran-xi-pdf', $groupedData)
            ->setPaper('a4', 'portrait');
    }

    private function styleOpdRow($sheet, int $row): void
    {
        $this->applyRowBorders($sheet, $row);
        $sheet->getStyle("B{$row}:C{$row}")->applyFromArray([
            'font' => ['name' => 'Arial', 'size' => 8.5, 'bold' => true],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_TOP,
                'wrapText' => true,
            ],
        ]);
        $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode(self::NUMBER_FORMAT_RP);
    }

    private function styleSubKegiatanRow($sheet, int $row, string $text): void
    {
        $this->applyRowBorders($sheet, $row);
        $sheet->getStyle("B{$row}:C{$row}")->applyFromArray([
            'font' => ['name' => 'Arial', 'size' => 8.5, 'bold' => true],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_TOP,
                'wrapText' => true,
            ],
        ]);
        $sheet->getStyle("E{$row}")->applyFromArray([
            'font' => ['name' => 'Arial', 'size' => 8.5, 'bold' => false],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
                'vertical' => Alignment::VERTICAL_TOP,
            ],
        ]);
        $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode(self::NUMBER_FORMAT_RP);

        $lines = max(1, (int) ceil(mb_strlen($text) / 80));
        if ($lines > 1) {
            $sheet->getRowDimension($row)->setRowHeight($lines * 14);
        }
    }

    private function styleItemRow($sheet, int $row, string $bentuk): void
    {
        $this->applyRowBorders($sheet, $row);
        $sheet->getStyle("A{$row}")->applyFromArray([
            'font' => ['name' => 'Arial', 'size' => 8.5, 'bold' => false],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
                'vertical' => Alignment::VERTICAL_TOP,
            ],
        ]);
        $sheet->getStyle("A{$row}")->getNumberFormat()->setFormatCode('0');

        $sheet->getStyle("B{$row}:D{$row}")->applyFromArray([
            'font' => ['name' => 'Arial', 'size' => 8.5, 'bold' => false],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_TOP,
                'wrapText' => true,
            ],
        ]);

        $sheet->getStyle("E{$row}")->applyFromArray([
            'font' => ['name' => 'Arial', 'size' => 8.5, 'bold' => false],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
                'vertical' => Alignment::VERTICAL_TOP,
            ],
        ]);
        $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode(self::NUMBER_FORMAT_RP);

        $lines = max(1, (int) ceil(mb_strlen($bentuk) / 14));
        if ($lines > 1) {
            $sheet->getRowDimension($row)->setRowHeight($lines * 13);
        }
    }

    private function applyRowBorders($sheet, int $row): void
    {
        $sheet->getStyle("A{$row}:E{$row}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);
    }
}
