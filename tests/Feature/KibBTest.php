<?php

namespace Tests\Feature;

use App\Models\KibB;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KibBTest extends TestCase
{
    use RefreshDatabase;

    private function createSarpras(): User
    {
        return User::factory()->sarpras()->create([
            'is_active' => true,
            'must_change_password' => false,
        ]);
    }

    public function test_sarpras_dapat_crud_kib_b_dengan_generate_otomatis_dan_manual(): void
    {
        $sarpras = $this->createSarpras();

        $this->actingAs($sarpras)->get(route('sarpras.kib.b.index'))->assertOk();
        $this->actingAs($sarpras)->get(route('sarpras.kib.b.create'))->assertOk();

        // 1. Tambah tanpa kode_barang & nomor_register -> otomatis KIB-B-0001 / 0001
        $this->actingAs($sarpras)->post(route('sarpras.kib.b.store'), [
            'nama_barang' => 'Proyektor LCD',
            'merk_type' => 'Epson EB-X500',
            'ukuran_cc' => '3600 Lumens',
            'bahan' => 'Plastik',
            'tahun_pembelian' => 2025,
            'no_pabrik' => 'PB-001',
            'asal_usul' => 'Pembelian BOS',
            'harga' => 6500000,
            'keterangan' => 'Lab RPL 1',
        ])->assertRedirect(route('sarpras.kib.b.index'));

        $first = KibB::firstOrFail();
        $this->assertSame('KIB-B-0001', $first->kode_barang);
        $this->assertSame('0001', $first->nomor_register);

        // 2. Tambah dengan kode_barang sama & register kosong -> otomatis 0002
        $this->actingAs($sarpras)->post(route('sarpras.kib.b.store'), [
            'kode_barang' => 'KIB-B-0001',
            'nama_barang' => 'Proyektor LCD Cadangan',
            'tahun_pembelian' => 2026,
            'harga' => 7000000,
        ])->assertRedirect(route('sarpras.kib.b.index'));

        $second = KibB::where('nama_barang', 'Proyektor LCD Cadangan')->firstOrFail();
        $this->assertSame('KIB-B-0001', $second->kode_barang);
        $this->assertSame('0002', $second->nomor_register);

        // 3. Edit & Update
        $this->actingAs($sarpras)->get(route('sarpras.kib.b.edit', $first))->assertOk();
        $this->actingAs($sarpras)->put(route('sarpras.kib.b.update', $first), [
            'kode_barang' => '02.06.03.02.01',
            'nama_barang' => 'Proyektor LCD Revisi',
            'nomor_register' => '0010',
            'tahun_pembelian' => 2025,
            'harga' => 6800000,
        ])->assertRedirect(route('sarpras.kib.b.index'));

        $first->refresh();
        $this->assertSame('02.06.03.02.01', $first->kode_barang);
        $this->assertSame('0010', $first->nomor_register);
        $this->assertSame('Proyektor LCD Revisi', $first->nama_barang);

        // 4. Filter pencarian & tahun
        $this->actingAs($sarpras)
            ->get(route('sarpras.kib.b.index', ['search' => 'Revisi', 'tahun' => 2025]))
            ->assertOk()
            ->assertSee('Proyektor LCD Revisi')
            ->assertDontSee('Proyektor LCD Cadangan');

        // 5. Soft Delete
        $this->actingAs($sarpras)->delete(route('sarpras.kib.b.destroy', $first))
            ->assertRedirect(route('sarpras.kib.b.index'));
        $this->assertSoftDeleted('kib_b', ['id' => $first->id]);
    }

    public function test_kib_b_menolak_harga_di_bawah_300000(): void
    {
        $sarpras = $this->createSarpras();

        $this->actingAs($sarpras)->post(route('sarpras.kib.b.store'), [
            'nama_barang' => 'Mouse Kabel',
            'harga' => 150000,
        ])->assertSessionHasErrors('harga');

        $this->assertDatabaseCount('kib_b', 0);
    }

    public function test_kajur_dan_kepala_sekolah_ditolak_mengakses_kib_b(): void
    {
        $kajur = User::factory()->kajur()->create(['is_active' => true, 'must_change_password' => false]);
        $kepsek = User::factory()->kepalaSekolah()->create(['is_active' => true, 'must_change_password' => false]);

        $this->actingAs($kajur)->get(route('sarpras.kib.b.index'))->assertForbidden();
        $this->actingAs($kepsek)->get(route('sarpras.kib.b.index'))->assertForbidden();
    }
}
