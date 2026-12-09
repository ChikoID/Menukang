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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('worker_id')->constrained()->cascadeOnDelete();
            $table->foreignId('price_reference_id')->nullable()->constrained()->nullOnDelete();

            $table->string('title');
            $table->text('description');
            // Isian khusus per jenis tukang (lihat App\Support\OrderDetailFields), disimpan sebagai JSON.
            $table->json('details')->nullable();

            // Lokasi pekerjaan: boleh alamat orang lain yang dipesankan (lihat contact_*).
            $table->text('address');
            $table->foreignId('district_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_phone', 20)->nullable();

            $table->date('scheduled_date')->nullable();
            $table->unsignedInteger('agreed_price')->nullable();
            $table->unsignedInteger('down_payment')->nullable();
            $table->string('material_by', 20)->nullable();

            $table->string('status', 20)->default('pending')->index();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();

            // Dashboard tukang/pelanggan menghitung pesanan per status untuk pemiliknya.
            $table->index(['worker_id', 'status']);
            $table->index(['customer_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
