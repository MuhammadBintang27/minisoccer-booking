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
        Schema::create('log_pembayaran', function (Blueprint $table) {
            $table->id('id_log_pembayaran');
            $table->foreignId('pembayaran_id')->constrained('pembayaran', 'id_pembayaran')->cascadeOnDelete();
            $table->string('event_type');
            $table->json('payload');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_pembayaran');
    }
};
