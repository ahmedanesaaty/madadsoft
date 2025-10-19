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
        Schema::create('hall_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number')->unique();
            $table->unsignedInteger('hall_id');
            // $table->foreignId('hall_id')->constrained('halls_tbl')->onDelete('restrict');
            $table->enum('booking_type', ['normal', 'tables']);
            $table->unsignedInteger('event_type_id');
            $table->decimal('amount', 10, 2);
            $table->string('currency');
            $table->decimal('advance_amount', 10, 2);
            $table->decimal('remaining_amount', 10, 2);
            $table->decimal('insurance_amount', 10, 2);
            $table->text('notes')->nullable();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('payment_reference')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->timestamp('booking_date');
            $table->foreign('hall_id')->references('id')->on('halls_tbl')
						->onDelete('restrict')
						->onUpdate('cascade');
            $table->foreign('event_type_id')->references('id')->on('EventType')
						->onDelete('restrict')
						->onUpdate('cascade');
                        // ->constrained('EventType')
                        $table->unsignedBigInteger('entity_id')->nullable();
                        $table->foreign('entity_id')->references('id')->on(config('ifrs.table_prefix').'entities');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hall_bookings');
    }
};
