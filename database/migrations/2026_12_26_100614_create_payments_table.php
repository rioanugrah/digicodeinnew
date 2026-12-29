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
        Schema::create('mikrotik_payments', function (Blueprint $table) {
            $table->id();
            // Relasi transaksi
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('mikrotik_voucher_id')
                ->nullable()
                ->constrained('mikrotik_vouchers')
                ->nullOnDelete();

            // Identitas pembayaran
            $table->string('invoice_number')->unique();
            $table->string('payment_method')->nullable();

            // Informasi nominal
            $table->decimal('amount', 15, 2);
            $table->decimal('admin_fee', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2);

            // Status pembayaran
            $table->enum('status', [
                'pending',
                'paid',
                'failed',
                'expired',
                'refunded'
            ])->default('pending');

            // Gateway pembayaran
            $table->string('payment_gateway')->nullable();
            $table->string('gateway_transaction_id')->nullable();
            $table->string('payment_reference')->nullable();

            // Bukti pembayaran manual
            $table->string('proof_of_payment')->nullable();

            // Waktu pembayaran
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();

            // Informasi tambahan
            $table->text('notes')->nullable();
            $table->json('gateway_response')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('payment_method');
            $table->index('gateway_transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mikrotik_payments');
    }
};
