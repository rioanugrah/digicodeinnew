<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mikrotik_voucher_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['hotspot', 'pppoe']);
            $table->string('router_profile');
            $table->unsignedInteger('price')->default(0);
            $table->unsignedInteger('duration_minutes')->nullable();
            $table->string('speed_label')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['type', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mikrotik_voucher_profiles');
    }
};
