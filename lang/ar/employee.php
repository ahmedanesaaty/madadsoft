<?php

return [
    // Employee Resource
    'employee' => [
        'label' => 'الموظفين',
        'single' => 'موظف',
        'navigation' => 'إدارة الموظفين',
        'group' => 'المستخدمين والصلاحيات',
        
        'title' => [
            'list' => 'قائمة الموظفين',
            'create' => 'إضافة موظف جديد',
            'edit' => 'تعديل موظف',
            'view' => 'عرض موظف',
        ],
        
        'fields' => [
            'name' => 'اسم الموظف',
            'username' => 'اسم المستخدم',
            'email' => 'البريد الإلكتروني',
            'password' => 'كلمة المرور',
            'password_confirmation' => 'تأكيد كلمة المرور',
            'is_active' => 'نشط',
            'notes' => 'ملاحظات',
            'roles' => 'الأدوار والصلاحيات',
            'last_login_at' => 'آخر تسجيل دخول',
            'created_at' => 'تاريخ الإنشاء',
            'entity' => 'الكيان/الشركة',
        ],
        
        'filters' => [
            'is_active' => 'الحالة',
            'active' => 'نشط',
            'inactive' => 'غير نشط',
            'all' => 'الكل',
            'has_roles' => 'لديه أدوار',
            'no_roles' => 'بدون أدوار',
        ],
        
        'actions' => [
            'activate' => 'تفعيل',
            'deactivate' => 'تعطيل',
            'reset_password' => 'إعادة تعيين كلمة المرور',
            'view_activities' => 'عرض سجل العمليات',
        ],
        
        'notifications' => [
            'created' => 'تم إنشاء الموظف بنجاح',
            'updated' => 'تم تحديث بيانات الموظف بنجاح',
            'deleted' => 'تم حذف الموظف بنجاح',
            'activated' => 'تم تفعيل الموظف',
            'deactivated' => 'تم تعطيل الموظف',
        ],
        
        'messages' => [
            'username_exists' => 'اسم المستخدم موجود بالفعل',
            'email_exists' => 'البريد الإلكتروني موجود بالفعل',
            'password_min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
            'no_roles' => 'لم يتم تعيين أدوار لهذا الموظف',
        ],
    ],

    // Employee Role Resource
    'role' => [
        'label' => 'الأدوار والصلاحيات',
        'single' => 'دور',
        'navigation' => 'أدوار الموظفين',
        'group' => 'المستخدمين والصلاحيات',
        
        'title' => [
            'list' => 'قائمة الأدوار',
            'create' => 'إضافة دور جديد',
            'edit' => 'تعديل دور',
            'view' => 'عرض دور',
        ],
        
        'fields' => [
            'name' => 'اسم الدور (بالإنجليزية)',
            'display_name' => 'الاسم المعروض',
            'description' => 'الوصف',
            'module' => 'النظام المرتبط',
            'permissions' => 'الصلاحيات',
            'is_active' => 'نشط',
            'employees_count' => 'عدد الموظفين',
            'entity' => 'الكيان/الشركة',
        ],
        
        'permissions' => [
            'view' => 'عرض',
            'create' => 'إضافة',
            'edit' => 'تعديل',
            'delete' => 'حذف',
        ],
        
        'filters' => [
            'module' => 'النظام',
            'is_active' => 'الحالة',
            'active' => 'نشط',
            'inactive' => 'غير نشط',
        ],
        
        'actions' => [
            'activate' => 'تفعيل',
            'deactivate' => 'تعطيل',
            'view_employees' => 'عرض الموظفين',
        ],
        
        'notifications' => [
            'created' => 'تم إنشاء الدور بنجاح',
            'updated' => 'تم تحديث الدور بنجاح',
            'deleted' => 'تم حذف الدور بنجاح',
            'activated' => 'تم تفعيل الدور',
            'deactivated' => 'تم تعطيل الدور',
        ],
        
        'messages' => [
            'name_exists' => 'اسم الدور موجود بالفعل',
            'no_active_modules' => 'لا توجد أنظمة مرخصة متاحة',
            'select_module_first' => 'يرجى اختيار النظام أولاً',
            'at_least_one_permission' => 'يجب تفعيل صلاحية واحدة على الأقل',
        ],
    ],

    // Activity Resource
    'activity' => [
        'label' => 'سجل العمليات',
        'single' => 'عملية',
        'navigation' => 'سجل عمليات الموظفين',
        'group' => 'المستخدمين والصلاحيات',
        
        'title' => [
            'list' => 'سجل العمليات',
            'view' => 'تفاصيل العملية',
        ],
        
        'fields' => [
            'employee' => 'الموظف',
            'description' => 'الوصف',
            'log_name' => 'نوع السجل',
            'event' => 'الحدث',
            'subject_type' => 'النوع',
            'subject_id' => 'المعرف',
            'causer_type' => 'المنفذ',
            'causer_id' => 'معرف المنفذ',
            'properties' => 'التفاصيل',
            'created_at' => 'التاريخ والوقت',
            'old_values' => 'القيم القديمة',
            'new_values' => 'القيم الجديدة',
        ],
        
        'events' => [
            'created' => 'إنشاء',
            'updated' => 'تعديل',
            'deleted' => 'حذف',
            'restored' => 'استعادة',
        ],
        
        'filters' => [
            'employee' => 'الموظف',
            'event' => 'نوع العملية',
            'date_from' => 'من تاريخ',
            'date_to' => 'إلى تاريخ',
            'log_name' => 'نوع السجل',
        ],
        
        'messages' => [
            'no_activities' => 'لا توجد عمليات مسجلة',
            'activity_details' => 'تفاصيل العملية',
        ],
    ],

    // Modules (SystemModule enum labels)
    'modules' => [
        'accounting' => 'النظام التجاري',
        'whatsapp_transfers' => 'حوالات الواتساب',
        'clinics' => 'العيادات',
        'halls' => 'القاعات',
        'stock' => 'المخازن',
        'travel' => 'السفريات',
        'recharge' => 'الشحن والرصيد',
        'wallet' => 'المحافظ الإلكترونية',
    ],

    // General
    'general' => [
        'search' => 'بحث...',
        'actions' => 'العمليات',
        'active' => 'نشط',
        'inactive' => 'غير نشط',
        'yes' => 'نعم',
        'no' => 'لا',
        'all' => 'الكل',
        'save' => 'حفظ',
        'cancel' => 'إلغاء',
        'delete' => 'حذف',
        'edit' => 'تعديل',
        'view' => 'عرض',
        'back' => 'رجوع',
        'confirm_delete' => 'هل أنت متأكد من الحذف؟',
        'unauthorized' => 'غير مصرح لك بالدخول',
        'inactive_employee' => 'حساب الموظف غير نشط',
        'no_permission' => 'ليس لديك صلاحية لهذه العملية',
    ],
];

