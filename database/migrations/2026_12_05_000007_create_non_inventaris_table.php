<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('non_inventaris', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang', 100)->index();
            $table->string('nama_barang', 255);
            $table->string('nomor_register', 50);
            $table->string('merk_type', 255)->nullable();
            $table->string('ukuran_cc', 100)->nullable();
            $table->string('bahan', 100)->nullable();
            $table->year('tahun_pembelian')->nullable()->index();
            $table->string('no_pabrik', 100)->nullable();
            $table->string('no_rangka', 100)->nullable();
            $table->string('no_mesin', 100)->nullable();
            $table->string('no_polisi', 50)->nullable();
            $table->string('no_bpkb', 100)->nullable();
            $table->string('asal_usul', 150)->nullable();
            $table->unsignedBigInteger('harga')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('non_inventaris');
    }
};
