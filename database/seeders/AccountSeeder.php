<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        // Insert data into ifrs_entities table
        DB::table('ifrs_entities')->insert([
            'id' => 7,
            'currency_id' => 1,
            'parent_id' => null,
            'name' => "Arja ",
            'multi_currency' => 0,
            'mid_year_balances' => 0,
            'year_start' => 2025,
            'destroyed_at' => null,
            'deleted_at' => null,
            'created_at' => '2025-05-08 17:29:42',
            'updated_at' => '2025-05-08 17:29:42',
            'locale' => 'en_GB',
            'account_id' => 15,
            'company_logo' => null,
            'address' => null,
            'phone' => null,
        ]);

        Schema::disableForeignKeyConstraints();
        // Insert data into accounts table
        DB::table('accounts')->insert([
            'id' => 15,
            'type' => 'admin',
            'parent_id' => null,
            'name' => 'Arja',
            'username' => '782333275',
            'email' => 'waleedaltam@gmail.com',
            'phone' => '782333275',
            'loginBy' => 'email',
            'address' => null,
            'lang' => null,
            'password' => Hash::make('782333275'),
            'otp_code' => '226067',
            'otp_activated_at' => null,
            'last_login' => null,
            'agent' => null,
            'host' => null,
            'is_login' => 0,
            'is_active' => 0,
            'is_notification_active' => 1,
            'deleted_at' => null,
            'created_at' => '2025-05-08 17:28:55',
            'updated_at' => '2025-05-08 17:29:42',
            'remember_token' => null,
            'current_team_id' => 7,
            'profile_photo_path' => null,
            'entity_id' => 7,
        ]);

        Schema::disableForeignKeyConstraints();//to allow to insert forign key to table

        DB::table('team_user')->insert([
            'entity_id' => 7,
            'account_id' => 15,
            'role' => 'super-admin',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Disable foreign key checks
        Schema::disableForeignKeyConstraints();

        // Truncate the users table
        // DB::table('users')->truncate();

        // Re-enable foreign key checks
        Schema::enableForeignKeyConstraints();
        $user = User::create(['name' => 'system', 'email' => 'admin@system.com', 'password' =>
        bcrypt('AdmSyt$m2'), "user_type" => 3, 'entity_id' => 7]);
        $user->assignRole("super-admin");
    }
}
