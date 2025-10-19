<?php

return [

    // ✅ إعدادات ظهور Resource الأدوار ضمن لوحة app
    'shield_resource' => [
        'should_register_navigation' => true,
        'slug' => 'shield/roles',
        'navigation_sort' => 33,
        'navigation_badge' => true,
        // ❗ لا تخليها true. لازم "نص" اسم المجموعة في المنيو:
        'navigation_group' => 'المستخدمين والصلاحيات',
        'is_globally_searchable' => false,
        'show_model_path' => false,
        // لوحتك متعددة الشركات (tenancy)
        'is_scoped_to_tenant' => true,
        'cluster' => null,
    ],

    // اسم المجموعة fallback (اختياري)
    'nav.group' => 'المستخدمين والصلاحيات',

    // ✅ اسم موديل التينانت صحيح (كان فيه تشكيل غريب على الحرف)
    'tenant_model' => 'App\\Models\\Accounts\\Entity',

    // موديل المستخدم (حساب الدخول)
    'auth_provider_model' => [
        'fqcn' => 'App\\Models\\Account',
    ],

    'super_admin' => [
        'enabled' => true,
        'name' => 'super_admin',
        'define_via_gate' => true,
        'intercept_gate' => 'before',
    ],

    // ✅ حدد أن الشيلد لهذا الـ Panel
    // لو إصدار Shield يدعم مصفوفة panels استخدم السطر التالي:
    'panels' => ['app'],
    // ولو كان ملفك يعتمد مفتاح قديم مثل 'panel_id' استخدم:
    // 'panel_id' => 'app',

    'permission_prefixes' => [
        'resource' => [
            'view',
            'view_any',
            'create',
            'update',
            'restore',
            'restore_any',
            'replicate',
            'reorder',
            'delete',
            'delete_any',
            'force_delete',
            'force_delete_any',
        ],
        'page' => 'page',
        'widget' => 'widget',
    ],

    'entities' => [
        'pages' => true,
        'widgets' => true,
        'resources' => true,
        'custom_permissions' => false,
    ],

    'generator' => [
        'option' => 'policies_and_permissions',
        'policy_directory' => 'Policies',
        'policy_namespace' => 'Policies',
    ],

    'exclude' => [
        'enabled' => false,
        'pages' => ['Dashboard'],
        'widgets' => ['AccountWidget', 'FilamentInfoWidget'],
        'resources' => [],
    ],

    'discovery' => [
        'discover_all_resources' => false,
        'discover_all_widgets' => false,
        'discover_all_pages' => false,
    ],

    'register_role_policy' => [
        'enabled' => false,
    ],
];
