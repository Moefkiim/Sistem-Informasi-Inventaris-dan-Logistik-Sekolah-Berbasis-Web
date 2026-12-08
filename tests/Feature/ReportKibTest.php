<?php

namespace Tests\Feature;

use App\Models\KibA;
use App\Models\KibB;
use App\Models\KibE;
use App\Models\KibF;
use App\Models\NonInventaris;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportKibTest extends TestCase
{
    use RefreshDatabase;

    private function createSarpras(): User
    {
        return User::factory()->sarpras()->create([
            'is_active' => true,
            'must_change_password' => false,
        ]);
    }

    public function test_sarpras_dapat_filter_dan_cetak_laporan_per_kib(): void
    {
        $sarpras = $this->createSarpras();

        KibA::create([
            'nama_barang' => 'Tanah Kampus Utama',
            'kode_barang' => 'KIB-A-0001',
            'nomor_register' => '0001',
            'tahun_pengadaan' => 2020,
            'harga' => 500000000,
        ]);
        KibB::create([
            'kode_barang' => 'KIB-B-0001',
            'nama_barang' => 'Proyektor LCD Epson',
            'nomor_register' => '0001',
            'tahun_pembelian' => 2025,
            'harga' => 6500000,
        ]);
        KibE::create([
            'jenis_aset' => 'hewan_tumbuhan',
            'nama_barang' => 'Pohon Mangga Praktik',
            'kode_barang' => 'KIB-E-0001',
            'nomor_register' => '0001',
            'hewan_tumbuhan_jenis' => 'Mangga Harum Manis',
            'hewan_tumbuhan_ukuran' => '3 Meter',
            'jumlah' => 5,
            'tahun_cetak_pembelian' => 2025,
            'harga' => 1500000,
        ]);
        KibF::create([
            'nama_barang' => 'Pembangunan Lab Baru',
            'jenis_bangunan' => 'P',
            'bertingkat' => true,
            'beton' => true,
            'tanggal_mulai' => '2026-03-01',
            'nilai_kontrak' => 350000,
        ]);
        NonInventaris::create([
            'kode_barang' => 'NON-INV-0001',
            'nama_barang' => 'Mouse Kabel USB',
            'nomor_register' => '0001',
            'tahun_pembelian' => 2026,
            'harga' => 75000,
        ]);

        // 1. Halaman laporan Sarpras menampilkan Filter KIB
        $this->actingAs($sarpras)->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Filter KIB');

        // 2. Filter per KIB di layar
        $this->actingAs($sarpras)->get(route('reports.index', ['type' => 'kib', 'kib' => 'kib_b']))
            ->assertOk()
            ->assertSee('KARTU INVENTARIS BARANG (KIB B)')
            ->assertSee('Proyektor LCD Epson')
            ->assertDontSee('Tanah Kampus Utama');

        // 3. Printout KIB A, KIB E (Permendagri Jenis/Ukuran), KIB F, Non Inventaris
        $this->actingAs($sarpras)->get(route('reports.index', ['type' => 'kib', 'kib' => 'kib_a', 'export' => 'print']))
            ->assertOk()
            ->assertSee('KARTU INVENTARIS BARANG (KIB A)')
            ->assertSee('Tanah Kampus Utama')
            ->assertSee('Jumlah Harga (Rp)')
            ->assertSee('Kepala SKPD')
            ->assertSee('Pengurus Barang');

        $this->actingAs($sarpras)->get(route('reports.index', ['type' => 'kib', 'kib' => 'kib_e', 'jenis_aset' => 'hewan_tumbuhan', 'export' => 'print']))
            ->assertOk()
            ->assertSee('Hewan/Tumbuhan: Jenis')
            ->assertSee('Hewan/Tumbuhan: Ukuran')
            ->assertSee('Mangga Harum Manis');

        $this->actingAs($sarpras)->get(route('reports.index', ['type' => 'kib', 'kib' => 'kib_f', 'export' => 'print']))
            ->assertOk()
            ->assertSee('Pembangunan Lab Baru')
            ->assertSee('Jumlah Nilai Kontrak (ribuan Rp)');

        $this->actingAs($sarpras)->get(route('reports.index', ['type' => 'kib', 'kib' => 'non_inventaris', 'export' => 'print']))
            ->assertOk()
            ->assertSee('DAFTAR BELANJA BARANG YANG TIDAK DIKAPITALISASI')
            ->assertSee('Mouse Kabel USB');
    }

    public function test_sarpras_dapat_ekspor_pdf_dan_excel_per_kib(): void
    {
        $sarpras = $this->createSarpras();

        KibB::create([
            'kode_barang' => 'KIB-B-0001',
            'nama_barang' => 'Laptop Guru',
            'nomor_register' => '0001',
            'tahun_pembelian' => 2026,
            'harga' => 9000000,
        ]);

        $pdfResponse = $this->actingAs($sarpras)->get(route('reports.pdf', ['type' => 'kib', 'kib' => 'kib_b']));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        $excelResponse = $this->actingAs($sarpras)->get(route('reports.excel', ['type' => 'kib', 'kib' => 'kib_b']));
        $excelResponse->assertOk();
        $this->assertStringContainsString('laporan-kib_b-', (string) $excelResponse->headers->get('content-disposition'));
    }

    public function test_kajur_dan_kepala_sekolah_tidak_dapat_akses_laporan_kib(): void
    {
        $kajur = User::factory()->kajur()->create(['is_active' => true, 'must_change_password' => false]);
        $kepsek = User::factory()->kepalaSekolah()->create(['is_active' => true, 'must_change_password' => false]);

        $this->actingAs($kajur)->get(route('reports.index'))->assertOk()->assertDontSee('Filter KIB');
        $this->actingAs($kepsek)->get(route('reports.index'))->assertOk()->assertDontSee('Filter KIB');

        $this->actingAs($kajur)->get(route('reports.index', ['type' => 'kib', 'kib' => 'kib_b']))->assertForbidden();
        $this->actingAs($kepsek)->get(route('reports.index', ['type' => 'kib', 'kib' => 'kib_b']))->assertForbidden();
        $this->actingAs($kajur)->get(route('reports.pdf', ['type' => 'kib', 'kib' => 'kib_b']))->assertForbidden();
        $this->actingAs($kepsek)->get(route('reports.excel', ['type' => 'kib', 'kib' => 'kib_b']))->assertForbidden();
    }
}
