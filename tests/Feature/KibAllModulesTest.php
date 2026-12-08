<?php

namespace Tests\Feature;

use App\Models\KibA;
use App\Models\KibC;
use App\Models\KibD;
use App\Models\KibE;
use App\Models\KibF;
use App\Models\NonInventaris;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KibAllModulesTest extends TestCase
{
    use RefreshDatabase;

    private function createSarpras(): User
    {
        return User::factory()->sarpras()->create([
            'is_active' => true,
            'must_change_password' => false,
        ]);
    }

    public function test_sarpras_dapat_crud_kib_a(): void
    {
        $sarpras = $this->createSarpras();

        $this->actingAs($sarpras)->get(route('sarpras.kib.a.index'))->assertOk();
        $this->actingAs($sarpras)->get(route('sarpras.kib.a.create'))->assertOk();

        $this->actingAs($sarpras)->post(route('sarpras.kib.a.store'), [
            'nama_barang' => 'Tanah Kampus Utama',
            'luas_m2' => 5000.50,
            'tahun_pengadaan' => 2010,
            'letak_alamat' => 'Jl. Pendidikan No. 1',
            'status_hak' => 'Hak Pakai',
            'harga' => 1500000000,
        ])->assertRedirect(route('sarpras.kib.a.index'));

        $kibA = KibA::firstOrFail();
        $this->assertSame('KIB-A-0001', $kibA->kode_barang);
        $this->assertSame('0001', $kibA->nomor_register);

        $this->actingAs($sarpras)->get(route('sarpras.kib.a.edit', $kibA))->assertOk();
        $this->actingAs($sarpras)->put(route('sarpras.kib.a.update', $kibA), [
            'kode_barang' => '01.01.01.01',
            'nomor_register' => '0005',
            'nama_barang' => 'Tanah Kampus Utama Revisi',
            'harga' => 1600000000,
        ])->assertRedirect(route('sarpras.kib.a.index'));

        $kibA->refresh();
        $this->assertSame('01.01.01.01', $kibA->kode_barang);
        $this->assertSame('Tanah Kampus Utama Revisi', $kibA->nama_barang);

        $this->actingAs($sarpras)->delete(route('sarpras.kib.a.destroy', $kibA))
            ->assertRedirect(route('sarpras.kib.a.index'));
        $this->assertSoftDeleted('kib_a', ['id' => $kibA->id]);
    }

    public function test_sarpras_dapat_crud_kib_c_d_dan_f_dengan_kode_tanah_opsional(): void
    {
        $sarpras = $this->createSarpras();
        $tanah = KibA::create([
            'nama_barang' => 'Tanah Sekolah',
            'kode_barang' => 'KIB-A-0001',
            'nomor_register' => '0001',
            'harga' => 1000000000,
        ]);

        // KIB C: simpan tanpa kode tanah (opsional/kosong), lalu update hubungkan ke KIB A
        $this->actingAs($sarpras)->post(route('sarpras.kib.c.store'), [
            'nama_barang' => 'Gedung Teori 1',
            'kondisi' => 'B',
            'bertingkat' => 1,
            'beton' => 1,
            'luas_lantai_m2' => 450,
            'harga' => 850000000,
        ])->assertRedirect(route('sarpras.kib.c.index'));

        $kibC = KibC::firstOrFail();
        $this->assertNull($kibC->kib_a_id);
        $this->assertNull($kibC->kode_tanah);

        $this->actingAs($sarpras)->put(route('sarpras.kib.c.update', $kibC), [
            'nama_barang' => 'Gedung Teori 1',
            'kondisi' => 'KB',
            'bertingkat' => 1,
            'beton' => 1,
            'kib_a_id' => $tanah->id,
            'harga' => 850000000,
        ])->assertRedirect(route('sarpras.kib.c.index'));

        $kibC->refresh();
        $this->assertSame($tanah->id, $kibC->kib_a_id);
        $this->assertSame('KIB-A-0001', $kibC->kode_tanah);

        // KIB D: Harga & Kondisi
        $this->actingAs($sarpras)->post(route('sarpras.kib.d.store'), [
            'nama_barang' => 'Jalan Paving Sekolah',
            'konstruksi' => 'Paving Block',
            'panjang_km' => 0.250,
            'lebar_m' => 4,
            'luas_m2' => 1000,
            'harga' => 120000000,
            'kondisi' => 'B',
        ])->assertRedirect(route('sarpras.kib.d.index'));

        $kibD = KibD::firstOrFail();
        $this->assertSame('KIB-D-0001', $kibD->kode_barang);
        $this->assertSame('B', $kibD->kondisi);

        // KIB F: tanpa kode barang/register, nilai kontrak satuan ribuan Rp
        $this->actingAs($sarpras)->post(route('sarpras.kib.f.store'), [
            'nama_barang' => 'Pembangunan Lab TKJ',
            'jenis_bangunan' => 'P',
            'bertingkat' => 1,
            'beton' => 1,
            'tanggal_mulai' => '2026-06-01',
            'nilai_kontrak' => 500000,
        ])->assertRedirect(route('sarpras.kib.f.index'));

        $kibF = KibF::firstOrFail();
        $this->assertSame('P', $kibF->jenis_bangunan);
        $this->assertSame(500000, $kibF->nilai_kontrak);

        // Delete C, D, F
        $this->actingAs($sarpras)->delete(route('sarpras.kib.c.destroy', $kibC))->assertRedirect(route('sarpras.kib.c.index'));
        $this->actingAs($sarpras)->delete(route('sarpras.kib.d.destroy', $kibD))->assertRedirect(route('sarpras.kib.d.index'));
        $this->actingAs($sarpras)->delete(route('sarpras.kib.f.destroy', $kibF))->assertRedirect(route('sarpras.kib.f.index'));
        $this->assertSoftDeleted('kib_c', ['id' => $kibC->id]);
        $this->assertSoftDeleted('kib_d', ['id' => $kibD->id]);
        $this->assertSoftDeleted('kib_f', ['id' => $kibF->id]);
    }

    public function test_kib_e_hanya_menyimpan_kelompok_aktif_dan_memakai_jenis_ukuran_permendagri(): void
    {
        $sarpras = $this->createSarpras();

        $this->actingAs($sarpras)->post(route('sarpras.kib.e.store'), [
            'jenis_aset' => 'hewan_tumbuhan',
            'nama_barang' => 'Pohon Mangga Kebun Praktik',
            'buku_judul_pencipta' => 'Harus Dikosongkan',
            'hewan_tumbuhan_jenis' => 'Mangga Harum Manis',
            'hewan_tumbuhan_ukuran' => 'Tinggi 3m',
            'jumlah' => 10,
            'tahun_cetak_pembelian' => 2025,
            'harga' => 2500000,
        ])->assertRedirect(route('sarpras.kib.e.index'));

        $kibE = KibE::firstOrFail();
        $this->assertSame('hewan_tumbuhan', $kibE->jenis_aset);
        $this->assertNull($kibE->buku_judul_pencipta);
        $this->assertSame('Mangga Harum Manis', $kibE->hewan_tumbuhan_jenis);
        $this->assertSame('Tinggi 3m', $kibE->hewan_tumbuhan_ukuran);
    }

    public function test_non_inventaris_crud_dan_validasi_harga_di_bawah_300000(): void
    {
        $sarpras = $this->createSarpras();

        // Tolak harga >= 300.000
        $this->actingAs($sarpras)->post(route('sarpras.kib.non_inventaris.store'), [
            'nama_barang' => 'Printer Inkjet',
            'harga' => 300000,
        ])->assertSessionHasErrors('harga');

        // Terima harga < 300.000
        $this->actingAs($sarpras)->post(route('sarpras.kib.non_inventaris.store'), [
            'nama_barang' => 'Mouse Optik Kabel',
            'merk_type' => 'Logitech B100',
            'tahun_pembelian' => 2026,
            'harga' => 75000,
        ])->assertRedirect(route('sarpras.kib.non_inventaris.index'));

        $item = NonInventaris::firstOrFail();
        $this->assertSame('NON-INV-0001', $item->kode_barang);
        $this->assertSame('0001', $item->nomor_register);

        $this->actingAs($sarpras)->delete(route('sarpras.kib.non_inventaris.destroy', $item))
            ->assertRedirect(route('sarpras.kib.non_inventaris.index'));
        $this->assertSoftDeleted('non_inventaris', ['id' => $item->id]);
    }

    public function test_kajur_dan_kepala_sekolah_ditolak_di_semua_modul_kib(): void
    {
        $kajur = User::factory()->kajur()->create(['is_active' => true, 'must_change_password' => false]);
        $kepsek = User::factory()->kepalaSekolah()->create(['is_active' => true, 'must_change_password' => false]);

        $routes = [
            'sarpras.kib.a.index',
            'sarpras.kib.c.index',
            'sarpras.kib.d.index',
            'sarpras.kib.e.index',
            'sarpras.kib.f.index',
            'sarpras.kib.non_inventaris.index',
        ];

        foreach ($routes as $name) {
            $this->actingAs($kajur)->get(route($name))->assertForbidden();
            $this->actingAs($kepsek)->get(route($name))->assertForbidden();
        }
    }
}
