<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class IfrsEntitiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Disable foreign key checks to avoid constraint issues
        Schema::disableForeignKeyConstraints();

        // Truncate the table to start fresh
        DB::table('ifrs_entities')->truncate();
        // DELETE FROM 'ifrs_entities';

        // Insert the data
        DB::table('ifrs_entities')->insert([
            [
                'id' => 1,
                'currency_id' => 1,
                'parent_id' => '1',
                'name' => 'أرجاء العالم',
                'multi_currency' => '1',
                'mid_year_balances' => '0',
                'year_start' => '2025',
                'destroyed_at' => null,
                'deleted_at' => null,
                'created_at' => null,
                'updated_at' => null,
                'locale' => 'ar_BH',
            ]
        ]);
// // Truncate the table to start fresh
// DB::table('users')->delete();

        // Disable foreign key checks
Schema::disableForeignKeyConstraints();

// Truncate the users table
DB::table('users')->truncate();

// Re-enable foreign key checks
Schema::enableForeignKeyConstraints();

// // Clear related table records first
// DB::table('ifrs_recycled_objects')->delete();

// // Then truncate the users table
// DB::table('users')->truncate();

        // Insert demo user into users table
        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'demo',
                'email' => 'demo@trips.com',
                'email_verified_at' => null,
                'password' => Hash::make('trip123456'),
                'remember_token' => null,
                'created_at' => null,
                'updated_at' => null,
                'entity_id' => 1,
                'destroyed_at' => null,
            ]
        ]);
    }
}
