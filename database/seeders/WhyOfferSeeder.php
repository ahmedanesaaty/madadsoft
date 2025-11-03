<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WhyOfferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('why_offers')->delete();
        $data=[
        // [
        //     'name' => 'باقة الوو 2000',
        //     'price' => 2420,
        //     'internet' => null,
        //     'messages' => 320,
        //     'calls' => 320,
        //     'unit_price' => 1.21,
        //     'quantity' => 2000,
        //     'unified_code' => 75
        // ],
        // [
        //     'name' => 'باقة الوو 900',
        //     'price' => 1089,
        //     'internet' => null,
        //     'messages' => 160,
        //     'calls' => 160,
        //     'unit_price' => 1.21,
        //     'quantity' => 900,
        //     'unified_code' => 74
        // ],
        // [
        //     'name' => 'باقة الوو500',
        //     'price' => 605,
        //     'internet' => null,
        //     'messages' => 80,
        //     'calls' => 80,
        //     'unit_price' => 1.21,
        //     'quantity' => 500,
        //     'unified_code' => 73
        // ],
        // [
        //     'name' => 'باقة الوو 250',
        //     'price' => 303,
        //     'internet' => null,
        //     'messages' => 40,
        //     'calls' => 40,
        //     'unit_price' => 1.21,
        //     'quantity' => 250,
        //     'unified_code' => 72
        // ],
        [
            'name' => 'فئة 6000 ريال',
            'price' => 7260,
            'internet' => null,
            'messages' => null,
            'calls' => null,
            'unit_price' => 1.21,
            'quantity' => 6000,
            'unified_code' => 95
        ],
        [
            'name' => 'باقة كرم 60 يوم',
            'price' => 2420,
            'internet' => null,
            'messages' => 250,
            'calls' => 1000,
            'unit_price' => 1.21,
            'quantity' => 2000,
            'unified_code' => 94
        ],
        [
            'name' => 'باقة كرم 45 يوم',
            'price' => 1089,
            'internet' => null,
            'messages' => 109,
            'calls' => 500,
            'unit_price' => 1.21,
            'quantity' => 900,
            'unified_code' => 93
        ],
        [
            'name' => 'باقة كرم 30 يوم',
            'price' => 605,
            'internet' => null,
            'messages' => 50,
            'calls' => 250,
            'unit_price' => 1.21,
            'quantity' => 500,
            'unified_code' => 92
        ],
        [
            'name' => 'باقة كرم 7 ايام',
            'price' => 303,
            'internet' => null,
            'messages' => 20,
            'calls' => 100,
            'unit_price' => 1.21,
            'quantity' => 250,
            'unified_code' => 91
        ],
    ];
    DB::table('why_offers')->insert($data);
    }
}
