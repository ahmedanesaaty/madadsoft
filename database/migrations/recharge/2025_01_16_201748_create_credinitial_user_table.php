<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('credentials', function (Blueprint $table) {
            $table->id();
            $table->string('userid');
            $table->string('username');
            $table->string('password');
            $table->timestamps();
        });

        // Insert initial data
        DB::table('credentials')->insert([
            [
                'userid' => '1',
                'username' => '777277125',
                'password' => 'madadsoft',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '2',
                'username' => '777277125',
                'password' => 'iqh3fi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('credentials');
    }
};



