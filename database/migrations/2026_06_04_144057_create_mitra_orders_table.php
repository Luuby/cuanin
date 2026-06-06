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
        Schema::create('mitra_orders', function (Blueprint $table) {
            $table->id('id_order');
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            $table->unsignedBigInteger('id_sampah');
            $table->decimal('berat_order', 10, 2);
            $table->text('keterangan')->nullable();
            $table->string('status')->default('Pending');
            $table->timestamps();

            $table->foreign('id_sampah')->references('id_sampah')->on('jenis_sampah')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mitra_orders');
    }
};
