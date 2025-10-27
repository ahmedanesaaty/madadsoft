<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('licenses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained('ifrs_entities');
            $t->foreignId('system_id')->constrained('systems');
            $t->enum('status', ['inactive','active','expired'])->default('inactive');
            $t->date('valid_until')->nullable();
            $t->json('meta')->nullable();
            $t->timestamps();
            $t->unique(['company_id','system_id']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('licenses');
    }
};


