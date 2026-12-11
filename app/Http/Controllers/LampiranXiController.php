<?php

namespace App\Http\Controllers;

use App\Services\LampiranDataService;
use App\Services\LampiranExporterService;
use App\Services\RkaParserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class LampiranXiController extends Controller
{
    public function __construct(
        private readonly RkaParserService $parser,
        private readonly LampiranDataService $dataService,
        private readonly LampiranExporterService $exporter,
    ) {}

    private function templatePath(): string
    {
        return storage_path('app/templates/lampiran-xi.xlsx');
    }

    private function templateInfo(): array
    {
        $path = $this->templatePath();
        $exists = file_exists($path);

        return [
            'exists' => $exists,
            'sizeKb' => $exists ? round(filesize($path) / 1024, 1) : 0,
            'updatedAt' => $exists ? date('d M Y, H:i', filemtime($path)) : '-',
        ];
    }

    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'data');
        if (!in_array($tab, ['data', 'template'], true)) {
            $tab = 'data';
        }

        return view('lampiran-xi.index', [
            'data' => $this->dataService->getGroupedData(),
            'template' => $this->templateInfo(),
            'activeTab' => $tab,
        ]);
    }

    public function template(): View
    {
        return view('lampiran-xi.index', [
            'data' => $this->dataService->getGroupedData(),
            'template' => $this->templateInfo(),
            'activeTab' => 'template',
        ]);
    }

    public function upload(Request $request): RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:xlsx,xls', 'max:20480'],
        ], [
            'files.required' => 'Pilih minimal satu file Excel terlebih dahulu.',
            'files.*.mimes' => 'Semua file harus berformat Excel (.xlsx atau .xls).',
        ]);

        $results = [];

        foreach ($request->file('files') as $file) {
            $originalName = $file->getClientOriginalName();
            try {
                $entries = $this->parser->parseMany($file->getRealPath(), $originalName);

                if (empty($entries)) {
                    $results[] = [
                        'file' => $originalName,
                        'status' => 'skipped',
                        'message' => 'Tidak ditemukan rekening 5.1.02.01.001.00039 atau 5.1.02.01.001.00040.',
                    ];
                    continue;
                }

                $itemCount = 0;
                $fileTotal = 0.0;
                $opds = [];

                foreach ($entries as $parsed) {
                    $this->dataService->upsertEntry($parsed);
                    $itemCount += count($parsed['items']);
                    $fileTotal += (float) $parsed['total'];
                    $opds[$parsed['opd']] = true;
                }

                $results[] = [
                    'file' => $originalName,
                    'status' => 'success',
                    'message' => count($entries) === 1
                        ? sprintf(
                            '%s — %s (%d item, Rp %s)',
                            $entries[0]['opd'],
                            $entries[0]['sub_kegiatan_nama'],
                            $itemCount,
                            number_format($fileTotal, 0, ',', '.')
                        )
                        : sprintf(
                            '%d OPD, %d Sub Kegiatan, %d item (Rp %s)',
                            count($opds),
                            count($entries),
                            $itemCount,
                            number_format($fileTotal, 0, ',', '.')
                        ),
                ];
            } catch (Throwable $e) {
                $results[] = [
                    'file' => $originalName,
                    'status' => 'error',
                    'message' => 'Gagal membaca file: ' . $e->getMessage(),
                ];
            }
        }

        return redirect()->route('lampiran-xi.index')->with('upload_results', $results);
    }

    public function removeEntry(string $key): RedirectResponse
    {
        $this->dataService->removeEntry($key);

        return redirect()->route('lampiran-xi.index')->with('status', 'Sub kegiatan berhasil dihapus dari daftar.');
    }

    public function clear(): RedirectResponse
    {
        $this->dataService->clearAll();

        return redirect()->route('lampiran-xi.index')->with('status', 'Semua data berhasil dikosongkan.');
    }

    public function downloadExcel()
    {
        $grouped = $this->dataService->getGroupedData();
        if (empty($grouped['opds'])) {
            return redirect()->route('lampiran-xi.index')->with('status', 'Belum ada data untuk diunduh.');
        }

        $path = $this->exporter->exportExcel($grouped);
        $filename = 'Penjabaran IX (APBD) ' . $grouped['tahun'] . '.xlsx';

        return response()->download($path, $filename)->deleteFileAfterSend(true);
    }

    public function downloadPdf()
    {
        $grouped = $this->dataService->getGroupedData();
        if (empty($grouped['opds'])) {
            return redirect()->route('lampiran-xi.index')->with('status', 'Belum ada data untuk diunduh.');
        }

        $pdf = $this->exporter->exportPdf($grouped);
        $filename = 'Penjabaran IX (APBD) ' . $grouped['tahun'] . '.pdf';

        return $pdf->download($filename);
    }

    public function uploadTemplate(Request $request): RedirectResponse
    {
        $request->validate([
            'template' => ['required', 'file', 'mimes:xlsx', 'max:10240'],
        ], [
            'template.required' => 'Pilih file template Excel (.xlsx) terlebih dahulu.',
            'template.mimes' => 'Template harus berformat .xlsx.',
        ]);

        $dir = dirname($this->templatePath());
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $request->file('template')->move($dir, 'lampiran-xi.xlsx');

        return redirect()->route('lampiran-xi.template')->with('status', 'Template Lampiran Modul Penjabaran IX berhasil diperbarui.');
    }

    public function downloadTemplate()
    {
        $path = $this->templatePath();
        if (!file_exists($path)) {
            return redirect()->route('lampiran-xi.template')->with('error', 'File template belum tersedia.');
        }

        return response()->download($path, 'Template Lampiran Penjabaran (APBD).xlsx');
    }
}
