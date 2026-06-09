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
        Schema::create('barang', function (Blueprint $table) {

            $table->id(); 
            $table->unsignedBigInteger('kategori_id');

            $table->foreign('kategori_id')
                ->references('id')
                ->on('kategori')
                ->onDelete('cascade');

            $table->string('nama_barang');

            $table->integer('jumlah_stok');

            $table->integer('stok_minimum');

            $table->string('satuan');

            $table->integer('harga_beli');

            $table->integer('harga_jual');

            $table->string('berat_ukuran')->nullable();

            $table->string('lokasi_simpan')->nullable();

            $table->text('deskripsi')->nullable();

            $table->string('foto_barang')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang'); // 
    }
};