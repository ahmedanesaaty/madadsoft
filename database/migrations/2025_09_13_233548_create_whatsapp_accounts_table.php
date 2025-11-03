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
        Schema::create('whatsapp_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('ifrs_entities')->cascadeOnDelete();
            $table->string('session_name')->unique();
            $table->string('phone_number')->nullable()->unique();
            $table->enum('status', ['pending','qr_issued','authenticated','ready','logged_out','error'])->default('pending');
            $table->json('device_meta')->nullable();
            $table->timestamp('last_qr_issued_at')->nullable();
            $table->timestamp('last_status_change_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_accounts');
    }
};


