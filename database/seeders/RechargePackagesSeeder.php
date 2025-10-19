<?php

namespace Database\Seeders;

use App\Models\recharge\Aden_net;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RechargePackagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('aden_net')->delete();
        Aden_net::insert([
            [
                'name' => 'باقة 20 جيجا بسعر',
                'data_gb' => 20,
                'price' => 3000,
            ],
            [
                'name' => 'باقة 40 جيجا بسعر',
                'data_gb' => 40,
                'price' => 6000,
            ],
            [
                'name' => 'باقة 60 جيجا بسعر',
                'data_gb' => 60,
                'price' => 9000,
            ],
            [
                'name' => 'باقة 80 جيجا بسعر',
                'data_gb' => 80,
                'price' => 12000,
            ],
            [
                'name' => 'باقة تجاري بسعر',
                'data_gb' => 30000,
                'price' => 30000,
            ],
        ]);
    }
}
