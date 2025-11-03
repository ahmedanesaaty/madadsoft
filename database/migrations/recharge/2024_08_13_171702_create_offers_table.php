<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Ø§Ù„Ø¨Ø§Ù‚Ø§Øª ÙŠÙ…Ù† Ù…ÙˆØ¨Ø§ÙŠÙ„
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->String('offerId');
            $table->String('offer_price');
            $table->String('offer_typ');
            $table->String('offer_line');
            $table->String('offer_nameAr');
            $table->String('offer_nameEn');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('offers');
    }
}


