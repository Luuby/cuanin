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
        Schema::create('transaksi_sampah', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_jemput')->constrained('penjemputan', 'id_jemput')->onDelete('cascade');
            $table->foreignId('id_sampah')->constrained('jenis_sampah', 'id_sampah')->onDelete('cascade');
            $table->float('berat_estimasi');
            $table->float('berat_aktual')->nullable();
            $table->integer('total_harga')->nullable();
            $table->enum('status_konfirmasi', ['Pending', 'Verified'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_sampahs');
    }
};
