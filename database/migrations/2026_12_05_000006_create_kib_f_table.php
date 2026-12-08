<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kib_f', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang', 255);
            $table->string('jenis_bangunan', 5)->default('P');
            $table->boolean('bertingkat')->default(false);
            $table->boolean('beton')->default(false);
            $table->decimal('luas_m2', 12, 2)->nullable();
            $table->text('letak_lokasi')->nullable();
            $table->date('dokumen_tanggal')->nullable();
            $table->string('dokumen_nomor', 150)->nullable();
            $table->date('tanggal_mulai')->nullable()->index();
            $table->string('status_tanah', 150)->nullable();
            $table->foreignId('kib_a_id')->nullable()->constrained('kib_a')->nullOnDelete();
            $table->string('kode_tanah', 100)->nullable();
            $table->string('asal_usul_pembiayaan', 150)->nullable();
            $table->unsignedBigInteger('nilai_kontrak')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kib_f');
    }
};
