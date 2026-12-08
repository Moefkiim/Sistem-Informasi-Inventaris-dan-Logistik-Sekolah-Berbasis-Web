<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kib_c', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang', 255);
            $table->string('kode_barang', 100)->index();
            $table->string('nomor_register', 50);
            $table->string('kondisi', 5)->default('B');
            $table->boolean('bertingkat')->default(false);
            $table->boolean('beton')->default(false);
            $table->decimal('luas_lantai_m2', 12, 2)->nullable();
            $table->text('letak_alamat')->nullable();
            $table->date('dokumen_tanggal')->nullable()->index();
            $table->string('dokumen_nomor', 150)->nullable();
            $table->decimal('luas_tanah_m2', 12, 2)->nullable();
            $table->string('status_tanah', 150)->nullable();
            $table->foreignId('kib_a_id')->nullable()->constrained('kib_a')->nullOnDelete();
            $table->string('kode_tanah', 100)->nullable();
            $table->string('asal_usul_tanah', 150)->nullable();
            $table->unsignedBigInteger('harga')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kib_c');
    }
};
