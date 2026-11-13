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
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('invoice_number')->unique();   // dipakai sebagai order_id ke Midtrans
            $table->string('status', 20)->default('pending');
            // pending, paid, processing, shipped, completed, expired, cancelled

            // ringkasan biaya (rupiah)
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('shipping_cost');
            $table->unsignedInteger('grand_total');
            $table->unsignedInteger('total_weight_gram');

            // pengiriman: salinan alamat saat checkout
            $table->string('courier', 20);
            $table->string('courier_service', 50);
            $table->string('recipient_name');
            $table->string('recipient_phone', 20);
            $table->text('address_detail');
            $table->string('district');
            $table->string('city');
            $table->string('province');
            $table->string('postal_code', 10);
            $table->string('tracking_number')->nullable();
            $table->timestamp('shipped_at')->nullable();

            // pembayaran
            $table->string('snap_token')->nullable();
            $table->string('payment_type', 50)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            // penanda stok sudah dikurangi (mencegah pengurangan ganda)
            $table->timestamp('stock_deducted_at')->nullable();

            $table->timestamps();
            $table->index('status');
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
