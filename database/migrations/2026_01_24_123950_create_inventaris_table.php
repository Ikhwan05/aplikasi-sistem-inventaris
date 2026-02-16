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

        Schema::create('inventaris', function (Blueprint $table) {
            $table->id();

            $table->string('kode_barang');
            $table->foreign('kode_barang')
                ->references('kode_barang')
                ->on('barang')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreignId('ruangan_id')
                ->constrained('ruangan')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->string('register')->nullable();
            $table->year('tahun_pembelian')->nullable();
            $table->enum('keadaan_barang', ['B', 'KB','RB'])->nullable(); // B = Baik, RB = Rusak Berat, KB = Kurang Baik
            $table->integer('jumlah_barang')->default(1);
            $table->bigInteger('jumlah_harga')->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventaris');
    }
};
