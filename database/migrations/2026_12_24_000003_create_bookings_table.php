<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('motorcycle_id')->constrained()->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone', 30);
            $table->date('booking_date');
            $table->string('booking_time', 10);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('amount');
            $table->string('payment_method', 20)->default('qris'); // qris, bca, mandiri
            $table->timestamp('payment_submitted_at')->nullable();
            $table->string('status', 30)->default('menunggu_pembayaran'); // menunggu_pembayaran, dikonfirmasi, dibatalkan
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('confirmed_at')->nullable();
            $table->string('delivery_location')->default('Showroom Reymoto Cilandak');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
