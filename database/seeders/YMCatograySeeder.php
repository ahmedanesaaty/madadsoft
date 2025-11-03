<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class YMCatograySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('y_m_catograys')->delete();

        $data = [
            [
                'Cat_num' => '200',
                'Cat_price' => '242',
                'Cat_Validity_period' => '8 أيام'
            ],

            [
                'Cat_num' => '400',
                'Cat_price' => '484',
                'Cat_Validity_period' => '16 أيام'
            ],

            [
                'Cat_num' => '600',
                'Cat_price' => '726',
                'Cat_Validity_period' => '24 أيام'
            ],

            [
                'Cat_num' => '800',
                'Cat_price' => '968',
                'Cat_Validity_period' => '32 أيام'
            ],

            [
                'Cat_num' => '1000',
                'Cat_price' => '1210',
                'Cat_Validity_period' => '40 أيام'
            ],

            [
                'Cat_num' => '1200',
                'Cat_price' => '1452',
                'Cat_Validity_period' => '48 أيام'
            ],

            [
                'Cat_num' => '2200',
                'Cat_price' => '2662',
                'Cat_Validity_period' => '88 أيام'
            ],
        ];
        DB::table('y_m_catograys')->insert($data);
    }
}
