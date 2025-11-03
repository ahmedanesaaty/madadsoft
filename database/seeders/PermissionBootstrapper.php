use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionBootstrapper extends Seeder
{
    public function run(): void
    {
        $guard = 'accounts';

        // 1) أنشئ (أو أكد) الصلاحيات التي يتوقعها الـ Policy بصيغته الحالية
        $policyAliases = [
            'view_trip::booking',
            'view_any_trip::booking',
            'create_trip::booking',
            'update_trip::booking',
            'restore_trip::booking',
            'restore_any_trip::booking',
            'replicate_trip::booking',
            'reorder_trip::booking',
            'delete_trip::booking',
            'delete_any_trip::booking',
            'force_delete_trip::booking',
            'force_delete_any_trip::booking',
        ];
        foreach ($policyAliases as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => $guard]);
        }

        // (اختياري) بعض صلاحيات Shield الشائعة لضمان وجودها على نفس الـ guard
        foreach ([
            'view_bookings', 'view_any_bookings', 'create_bookings', 'update_bookings',
            'delete_bookings', 'delete_any_bookings',
            'page_AccountStatement', 'page_Dashboard', 'page_WhatsLink',
        ] as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => $guard]);
        }

        // 2) أنشئ/حدّث دور السوبر أدمن على نفس الـ guard وأعطه كل صلاحيات هذا الـ guard
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => $guard]);
        $role->syncPermissions(Permission::where('guard_name', $guard)->get());

        // 3) اربط الدور بمستخدم ضمن "سياق التنانت" الصحيح
        $userModel = \App\Models\Account::class;           // عدّل إذا كان موديلك مختلف
        $teamKey   = config('permission.column_names.team_foreign_key', 'entity_id'); // متوافق مع Spatie (عندك غالبًا entity_id)

        if (class_exists($userModel)) {
            $user = $userModel::query()->first();          // اختر أي مستخدم تبي تجربه عليه
            if ($user) {
                // استخرج الـ entity/tenant id من المستخدم
                $tenantId = $user->{$teamKey}
                         ?? $user->entity_id
                         ?? $user->company_id
                         ?? null;

                if ($tenantId) {
                    // ثبّت سياق التنانت قبل إسناد الدور (هذا هو المفتاح لحل خطأ NULL)
                    app(PermissionRegistrar::class)->setPermissionsTeamId($tenantId);

                    // الآن يمكن إسناد الدور بنجاح (سيُخزن entity_id في model_has_roles)
                    $user->assignRole('super_admin');
                } else {
                    // لو المستخدم ما عنده entity_id، تجاوز الإسناد بدل ما نفشل
                    // يمكنك لاحقًا إسناد الدور بعد تسجيل الدخول لِتنانت/كيان محدد
                }
            }
        }
    }
}
