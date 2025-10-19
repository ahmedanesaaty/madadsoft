<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call(RechargePackagesSeeder::class);
        $this->call(newSeeder::class);
        $this->call(YMCatograySeeder::class);

        $this->call(SabaphoneSeeder::class);
        $this->call(WhyOfferSeeder::class);
        $this->call(YouOffersSeeder::class);
        // $this->call(IfrsEntitiesTableSeeder::class);
        $this->call(YemenNetOfferSeeder::class);
        // $this->call(AccountSeeder::class);
        $this->call(SystemAdminSeeder::class);
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
