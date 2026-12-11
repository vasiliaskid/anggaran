<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\LampiranDataService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(LampiranDataService $dataService): View
    {
        $penjabaran = $dataService->getGroupedData();
        $templatePath = storage_path('app/templates/lampiran-xi.xlsx');
        $templateExists = file_exists($templatePath);

        $modules = [
            [
                'code' => 'MODUL-01',
                'name' => 'Modul Penjabaran IX',
                'desc' => 'Penyusunan otomatis daftar alokasi belanja barang untuk dijual/diserahkan (Rekening 00039 & 00040) dari file MASTER.xlsx atau RKA ke format Excel & PDF.',
                'status' => 'Aktif',
                'route' => route('lampiran-xi.index'),
                'template_route' => route('lampiran-xi.template'),
                'template_ready' => $templateExists,
                'metric_label' => 'Data Sesi Ini',
                'metric_value' => $penjabaran['total_opd'] > 0
                    ? "{$penjabaran['total_opd']} OPD • Rp " . number_format($penjabaran['grand_total'], 0, ',', '.')
                    : 'Siap digunakan',
            ],
        ];

        $adminCount = User::where('role', 'admin')->count();
        $operatorCount = User::where('role', '!=', 'admin')->count();

        return view('dashboard', [
            'data' => $penjabaran,
            'modules' => $modules,
            'totalModules' => count($modules),
            'totalUsers' => $adminCount + $operatorCount,
            'adminCount' => $adminCount,
            'operatorCount' => $operatorCount,
        ]);
    }
}
