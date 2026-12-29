<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mikrotik_vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mikrotik_voucher_profile_id')->constrained()->cascadeOnDelete();
            $table->string('batch_code', 40)->index();
            $table->enum('type', ['hotspot', 'pppoe']);
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('status', ['pending', 'synced', 'sold', 'used', 'disabled', 'failed'])->default('pending');
            $table->timestamp('synced_at')->nullable();
            $table->timestamp('sold_at')->nullable();
            $table->timestamps();
            $table->index(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mikrotik_vouchers');
    }
};
