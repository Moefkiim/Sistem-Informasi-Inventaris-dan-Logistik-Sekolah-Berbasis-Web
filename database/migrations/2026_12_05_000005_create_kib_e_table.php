<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kib_e', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_aset', 30)->default('buku')->index();
            $table->string('nama_barang', 255);
            $table->string('kode_barang', 100)->index();
            $table->string('nomor_register', 50);
            $table->string('buku_judul_pencipta', 255)->nullable();
            $table->string('buku_spesifikasi', 255)->nullable();
            $table->string('kesenian_asal_daerah', 150)->nullable();
            $table->string('kesenian_pencipta', 150)->nullable();
            $table->string('kesenian_bahan', 150)->nullable();
            $table->string('hewan_tumbuhan_jenis', 150)->nullable();
            $table->string('hewan_tumbuhan_ukuran', 150)->nullable();
            $table->unsignedInteger('jumlah')->default(1);
            $table->year('tahun_cetak_pembelian')->nullable()->index();
            $table->string('asal_usul', 150)->nullable();
            $table->unsignedBigInteger('harga')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kib_e');
    }
};
