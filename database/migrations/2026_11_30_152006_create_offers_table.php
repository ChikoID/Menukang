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
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('down_payment')->default(0);
            $table->string('material_by', 20)->nullable();
            $table->unsignedSmallInteger('estimated_days')->nullable();
            $table->text('notes')->nullable();
            // Diisi saat pelanggan menyetujui; setelah itu penawaran dan rinciannya tidak bisa diubah.
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
