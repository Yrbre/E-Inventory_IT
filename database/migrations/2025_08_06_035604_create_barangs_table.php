<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('cascade');
            $table->string('nama_pengguna')->nullable();
            $table->string('dept')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('sn')->unique();
            $table->string('merek');
            $table->string('tipe_model')->nullable();
            $table->string('os')->nullable();
            $table->integer('ram')->nullable()->comment('dalam GB');
            $table->integer('rom')->nullable()->comment('dalam GB');
            $table->enum('kondisi', ['Baru', 'Bekas', 'Rusak'])->default('Baru');
            $table->enum('status', ['Aktif', 'Spare', 'Dispose'])->default('Aktif');
            $table->enum('network', ['Offline', 'Online',])->default('Online');
            $table->date('tanggal_datang')->nullable();
            $table->text('keterangan')->nullable();
            $table->date('dispose_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
