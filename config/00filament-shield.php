<?php
use  App\Filament\Clusters\BranchCluster;
return [
    'shield_resource' => [
        'should_register_navigation' => true,
        'slug' => 'shield/roles',
        'navigation_sort' => 35,
        'navigation_badge' => true,
        'navigation_group' => null,
        'is_globally_searchable' => false,
        'show_model_path' => false,
        'is_scoped_to_tenant' => true,
       // 'cluster' => BranchCluster::class,
    ],

    'auth_provider_model' => [
        'fqcn' => 'App\\Models\\User',
    ],

    'super_admin' => [
        'enabled' => true,
        'name' => 'super_admin',
        'define_via_gate' => true,
        'intercept_gate' => 'after', // after
    ],

    'panel_user' => [
        'enabled' => false,
        'name' => 'panel_user',
    ],

    'permission_prefixes' => [
        'resource' => [
            'view_any',
            'view',
            //  'show_other' ,
           // 'view_other',
            'create',
            'update',
            'update_other',
           
           // 'restore_any',
           // 'replicate',
        //    'reorder',
      
            'delete',
            'delete_other',
            // 'restore',
           // 'delete_any',
           // 'force_delete',
        //   'force_delete_any',
        ],

        'page' => 'page',
        'widget' => 'widget',
    ],

    'entities' => [
        'pages' => true,
        'widgets' => true,
        'resources' => true,
        'custom_permissions' => true,
    ],

    'generator' => [
       'option' => 'policies_and_permissions',
       //'option' => 'policies',
    //'option' => 'permissions',
        'policy_directory' => 'Policies',
        'policy_namespace' => 'Policies',
    ],

    'exclude' => [
        'enabled' => true,

        'pages' => [
            'Dashboard',
        ],

        'widgets' => [
            'AccountWidget', 'FilamentInfoWidget',
        ],

        'resources' => [
            "CompanyAdminResource",
            "CompanyResource",
            "UserResource",
            "RoleResource",
            "EntityResource"
        ],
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
