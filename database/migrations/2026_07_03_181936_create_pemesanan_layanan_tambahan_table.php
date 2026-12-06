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
        Schema::create('pemesanan_layanan_tambahan', function (Blueprint $table) {
            $table->id('id_pemesanan_layanan_tambahan');
            $table->foreignId('pemesanan_id')->constrained('pemesanan', 'id_pemesanan')->cascadeOnDelete();
            $table->foreignId('layanan_tambahan_id')->constrained('layanan_tambahan', 'id_layanan_tambahan')->cascadeOnDelete();
            $table->unsignedInteger('jumlah')->default(1);
            $table->decimal('harga', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanan_layanan_tambahan');
    }
};
