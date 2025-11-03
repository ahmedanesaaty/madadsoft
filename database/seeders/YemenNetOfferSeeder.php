<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class YemenNetOfferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('yemen_net_offers')->delete();

        $data = [
            [
                'offer_line_type' => '1M',
                'offer_much_GB' => '10GB',
                'offer_price' => '1575'
            ],

            [
                'offer_line_type' => '1M',
                'offer_much_GB' => '24GB',
                'offer_price' => '3150'
            ],

            [
                'offer_line_type' => '1M',
                'offer_much_GB' => '100GB',
                'offer_price' => '10500'
            ],


            [
                'offer_line_type' => '2M',
                'offer_much_GB' => '24GB',
                'offer_price' => '2520'
            ],

            [
                'offer_line_type' => '2M',
                'offer_much_GB' => '50GB',
                'offer_price' => '4750'
            ],

            [
                'offer_line_type' => '2M',
                'offer_much_GB' => '188GB',
                'offer_price' => '15570'
            ],


            [
                'offer_line_type' => '4M',
                'offer_much_GB' => '66GB',
                'offer_price' => '6930'
            ],

            [
                'offer_line_type' => '4M',
                'offer_much_GB' => '280GB',
                'offer_price' => '26250'
            ],

            [
                'offer_line_type' => '4M',
                'offer_much_GB' => '480GB',
                'offer_price' => '39900'
            ],


            [
                'offer_line_type' => '8M',
                'offer_much_GB' => '120GB',
                'offer_price' => '12600'
            ],

            [
                'offer_line_type' => '8M',
                'offer_much_GB' => '420GB',
                'offer_price' => '39375'
            ],

            [
                'offer_line_type' => '8M',
                'offer_much_GB' => '720GB',
                'offer_price' => '59850'
            ],

            [
                'offer_line_type' => '4G',
                'offer_much_GB' => '15GB',
                'offer_price' => '2400'
            ],

            [
                'offer_line_type' => '4G',
                'offer_much_GB' => '25GB',
                'offer_price' => '4000'
            ],

            [
                'offer_line_type' => '4G',
                'offer_much_GB' => '60GB',
                'offer_price' => '8000'
            ],

            [
                'offer_line_type' => '4G',
                'offer_much_GB' => '130GB',
                'offer_price' => '16000'
            ],

            [
                'offer_line_type' => '4G',
                'offer_much_GB' => '250GB',
                'offer_price' => '26000'
            ],

            [
                'offer_line_type' => '4G',
                'offer_much_GB' => '500GB',
                'offer_price' => '46000'
            ],

        ];

        DB::table('yemen_net_offers')->insert($data);
    }
}
