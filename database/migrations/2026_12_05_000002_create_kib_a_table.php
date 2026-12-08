<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kib_a', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang', 255);
            $table->string('kode_barang', 100)->index();
            $table->string('nomor_register', 50);
            $table->decimal('luas_m2', 12, 2)->nullable();
            $table->year('tahun_pengadaan')->nullable()->index();
            $table->text('letak_alamat')->nullable();
            $table->string('status_hak', 150)->nullable();
            $table->date('sertifikat_tanggal')->nullable();
            $table->string('sertifikat_nomor', 150)->nullable();
            $table->string('penggunaan', 255)->nullable();
            $table->string('asal_usul', 150)->nullable();
            $table->unsignedBigInteger('harga')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kib_a');
    }
};
