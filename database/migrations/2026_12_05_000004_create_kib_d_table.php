<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kib_d', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang', 255);
            $table->string('kode_barang', 100)->index();
            $table->string('nomor_register', 50);
            $table->string('konstruksi', 150)->nullable();
            $table->decimal('panjang_km', 12, 3)->nullable();
            $table->decimal('lebar_m', 12, 2)->nullable();
            $table->decimal('luas_m2', 12, 2)->nullable();
            $table->text('letak_lokasi')->nullable();
            $table->date('dokumen_tanggal')->nullable()->index();
            $table->string('dokumen_nomor', 150)->nullable();
            $table->string('status_tanah', 150)->nullable();
            $table->foreignId('kib_a_id')->nullable()->constrained('kib_a')->nullOnDelete();
            $table->string('kode_tanah', 100)->nullable();
            $table->string('asal_usul_tanah', 150)->nullable();
            $table->unsignedBigInteger('harga')->default(0);
            $table->string('kondisi', 5)->default('B');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kib_d');
    }
};
