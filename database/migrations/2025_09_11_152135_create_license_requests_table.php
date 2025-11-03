<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('license_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();
            $table->string('device_uid', 128);
            $table->string('device_name')->nullable();
            $table->string('hardware_serial')->nullable();
            $table->string('machine_id')->nullable();
            $table->enum('status', ['pending', 'approved', 'denied'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();

            $table->index(['account_id', 'device_uid']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('license_requests');
    }
};




