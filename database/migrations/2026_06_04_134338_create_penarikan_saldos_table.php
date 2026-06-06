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
        Schema::create('penarikan_saldo', function (Blueprint $table) {
            $table->id('id_penarikan');
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            $table->integer('nominal');
            $table->string('metode_pembayaran', 50);
            $table->string('nomor_rekening', 50);
            $table->string('atas_nama', 100);
            $table->string('bukti_transfer')->nullable();
            $table->enum('status', ['Pending', 'Selesai', 'Ditolak'])->default('Pending');
            $table->text('alasan_ditolak')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penarikan_saldos');
    }
};
