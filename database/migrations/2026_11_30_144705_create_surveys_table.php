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
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();

            // Kunjungan survei ke lokasi dan biayanya.
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('surveyed_at')->nullable();
            $table->unsignedInteger('fee')->default(0);
            $table->boolean('fee_deducted')->default(false);
            $table->text('findings')->nullable();
            // Penawaran harga ada di tabel offers; persetujuannya terkunci sampai semua saran teknis survei ini dicentang.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surveys');
    }
};
