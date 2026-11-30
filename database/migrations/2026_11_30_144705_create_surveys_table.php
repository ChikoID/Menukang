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

            // Penawaran tukang setelah survei; terkunci sampai semua saran teknis dicentang pelanggan.
            $table->unsignedInteger('quoted_price')->nullable();
            $table->unsignedInteger('quoted_down_payment')->nullable();
            $table->string('material_by', 20)->nullable();
            $table->unsignedSmallInteger('estimated_days')->nullable();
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
