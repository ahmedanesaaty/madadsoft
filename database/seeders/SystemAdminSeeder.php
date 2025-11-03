<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;

class SystemAdminSeeder extends Seeder
{
    public function run(): void
    {
        // تأكيد إعدادات الفرق أثناء التنفيذ
        config(['permission.teams' => true, 'permission.team_foreign_key' => 'entity_id']);

        $now    = Carbon::now();
        $guard  = 'web';
        $teamId = 1; // نفس قيمة entity_id

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // لا معاملات. نظِّف الجداول المطلوبة فقط.
        Schema::disableForeignKeyConstraints();
        foreach (['model_has_permissions','model_has_roles','role_has_permissions','permissions','roles','users','ifrs_entities'] as $t) {
            if (Schema::hasTable($t)) DB::table($t)->truncate();
        }
        Schema::enableForeignKeyConstraints();

        // كيان أساسي id=1
        if (Schema::hasTable('ifrs_entities')) {
            DB::table('ifrs_entities')->insert([[
                'id' => 1,
                'currency_id' => 1,
                'parent_id' => 1,
                'name' => 'أرجاء العالم',
                'multi_currency' => 1,
                'mid_year_balances' => 0,
                'year_start' => 2025,
                'locale' => 'ar_BH',
                'created_at' => $now,
                'updated_at' => $now,
            ]]);
        }

        // صلاحيات ودور
        foreach (['access admin','manage users','manage roles'] as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => $guard]);
        }
        $super = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => $guard]);
        $super->syncPermissions(Permission::where('guard_name', $guard)->get());

        // مستخدمان entity_id=1
        $u1 = User::create([
            'name' => 'system',
            'email' => 'madadsoft@soft.com',
            'password' => Hash::make('AdmSyt$m2'),
            'user_type' => 3,
            'entity_id' => 1,
            'email_verified_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $u2 = User::create([
            'name' => 'system2',
            'email' => 'system2@newmada.tech',
            'password' => Hash::make('AdRctSyt$m2'),
            'user_type' => 3,
            'entity_id' => 1,
            'email_verified_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // مرِّر الفريق صراحة حتى لا يكتب NULL في model_has_roles.entity_id
        app(PermissionRegistrar::class)->setPermissionsTeamId($teamId);
        $u1->assignRole($super, $teamId);
        $u2->assignRole($super, $teamId);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
