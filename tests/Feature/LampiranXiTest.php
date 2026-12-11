<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\LampiranDataService;
use App\Services\LampiranExporterService;
use App\Services\RkaParserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class LampiranXiTest extends TestCase
{
    use RefreshDatabase;

    public function test_parses_all_sample_rka_files_and_sorts_alphabetically(): void
    {
        $parser = app(RkaParserService::class);
        $dataService = app(LampiranDataService::class);

        $files = glob(base_path('../RKA Belanja *.xlsx'));
        $this->assertCount(4, $files);

        foreach ($files as $file) {
            $parsed = $parser->parse($file);
            $this->assertNotEmpty($parsed['items'], "Expected items in {$file}");
            $dataService->upsertEntry($parsed);
        }

        $grouped = $dataService->getGroupedData();
        $this->assertEquals('2027', $grouped['tahun']);
        $this->assertEquals(4, $grouped['total_opd']);
        $this->assertEquals(4, $grouped['total_sub_kegiatan']);
        $this->assertEquals(8, $grouped['total_items']);
        $this->assertEquals(614620000.0, $grouped['grand_total']);

        $opdNames = array_column($grouped['opds'], 'opd');
        $this->assertEquals([
            'Badan Pengelolaan Keuangan dan Pendapatan Daerah',
            'Dinas Ketahanan Pangan, Pertanian, dan Perikanan',
            'Dinas Pemuda, Olahraga dan Pariwisata',
            'Sekretariat DPRD',
        ], $opdNames);

        $this->assertEquals('Penagihan Pajak Daerah', $grouped['opds'][0]['sub_kegiatans'][0]['sub_kegiatan_nama']);
        $this->assertEquals(182038000.0, $grouped['opds'][0]['sub_kegiatans'][0]['total']);
    }

    public function test_batch_and_susulan_upload_plus_template_inside_modul_penjabaran_ix(): void
    {
        $user = User::factory()->create(['role' => 'operator']);
        $this->actingAs($user);

        $files = glob(base_path('../RKA Belanja *.xlsx'));
        sort($files);

        $batch1 = [
            new UploadedFile($files[0], basename($files[0]), 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true),
            new UploadedFile($files[2], basename($files[2]), 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true),
        ];

        $this->post('/penjabaran-ix/upload', ['files' => $batch1])->assertRedirect('/penjabaran-ix');

        $batch2 = [
            new UploadedFile($files[1], basename($files[1]), 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true),
            new UploadedFile($files[3], basename($files[3]), 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true),
        ];

        $this->post('/penjabaran-ix/upload', ['files' => $batch2])->assertRedirect('/penjabaran-ix');

        $this->get('/penjabaran-ix')
            ->assertOk()
            ->assertSee('Modul Penjabaran IX')
            ->assertSee('Badan Pengelolaan Keuangan dan Pendapatan Daerah')
            ->assertSee('Penagihan Pajak Daerah')
            ->assertSee('614.620.000');

        // Template Lampiran lives inside Modul Penjabaran IX
        $this->get('/penjabaran-ix/template')
            ->assertOk()
            ->assertSee('Template Lampiran Aktif')
            ->assertSee('lampiran-xi.xlsx');

        $exporter = app(LampiranExporterService::class);
        $grouped = app(LampiranDataService::class)->getGroupedData();
        $xlsxPath = $exporter->exportExcel($grouped);
        $this->assertFileExists($xlsxPath);

        $spreadsheet = IOFactory::load($xlsxPath);
        $sheet = $spreadsheet->getActiveSheet();
        $this->assertEquals('Badan Pengelolaan Keuangan dan Pendapatan Daerah', $sheet->getCell('B4')->getValue());
        $this->assertEquals('Sub Kegiatan : Penagihan Pajak Daerah', $sheet->getCell('B5')->getValue());
        $this->assertEquals(182038000, $sheet->getCell('E5')->getValue());
        $this->assertEquals(1, $sheet->getCell('A6')->getValue());
        $this->assertNull($sheet->getCell('B6')->getValue());
        $this->assertNull($sheet->getCell('C6')->getValue());
        $this->assertEquals('Belanja Barang Elektronik yang diserahkan kepada wajib pajak', $sheet->getCell('D6')->getValue());
        $this->assertEquals(89038000, $sheet->getCell('E6')->getValue());
        @unlink($xlsxPath);

        $pdfResponse = $this->get('/penjabaran-ix/download/pdf');
        $pdfResponse->assertOk();
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
    }

    public function test_username_login_single_admin_account_and_role_access(): void
    {
        $this->seed();

        // Only 1 seeded account: username 'admin'
        $this->assertEquals(1, User::count());
        $this->assertDatabaseHas('users', ['username' => 'admin', 'role' => 'admin']);

        // Login page does not show demo credentials
        $this->get('/login')
            ->assertOk()
            ->assertSee('Username / NIP')
            ->assertDontSee('Akun Demo')
            ->assertDontSee('sragenkab.go.id');

        $this->get('/')->assertRedirect('/login');

        // Login with username 'admin'
        $this->post('/login', [
            'username' => 'admin',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Beranda')
            ->assertSee('Modul Penjabaran IX')
            ->assertSee('Pengaturan');

        $this->get('/admin/users')->assertOk()->assertSee('Administrator BPKPD');

        // Admin creates an operator with NIP as username
        $this->post('/admin/users', [
            'username' => '197809231998031003',
            'name' => 'Operator NIP',
            'password' => 'secret123',
            'role' => 'operator',
            'opd' => 'BPKPD',
        ])->assertRedirect('/admin/users');

        $this->post('/logout')->assertRedirect('/login');

        // Operator logs in via NIP and cannot access /admin/users
        $this->post('/login', [
            'username' => '197809231998031003',
            'password' => 'secret123',
        ])->assertRedirect('/dashboard');

        $this->get('/dashboard')->assertOk()->assertDontSee('/admin/users');
        $this->get('/admin/users')->assertForbidden();
    }

    public function test_parses_master_xlsx_and_exports_excel_and_pdf(): void
    {
        $masterPath = base_path('../MASTER.xlsx');
        $this->assertFileExists($masterPath);

        $user = User::factory()->create(['role' => 'operator']);
        $this->actingAs($user);

        $upload = new UploadedFile(
            $masterPath,
            'MASTER.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );

        $this->post('/penjabaran-ix/upload', ['files' => [$upload]])
            ->assertRedirect('/penjabaran-ix');

        $grouped = app(LampiranDataService::class)->getGroupedData();
        $this->assertEquals(36, $grouped['total_opd']);
        $this->assertEquals(85, $grouped['total_sub_kegiatan']);
        $this->assertEquals(442, $grouped['total_items']);
        $this->assertEquals(7242777500.0, $grouped['grand_total']);

        $opds = array_column($grouped['opds'], 'opd');
        $sorted = $opds;
        usort($sorted, 'strnatcasecmp');
        $this->assertEquals($sorted, $opds);

        $exporter = app(LampiranExporterService::class);
        $xlsxPath = $exporter->exportExcel($grouped);
        $this->assertFileExists($xlsxPath);
        @unlink($xlsxPath);

        $pdfResponse = $this->get('/penjabaran-ix/download/pdf');
        $pdfResponse->assertOk();
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
    }
}
