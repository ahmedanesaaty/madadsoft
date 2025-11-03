<?php
return [
    "cluster"=>[
        // "setting" =>"المستخدمين والصلاحيات",
        // "accounting" =>" الحسابات",
        "groupnav" =>" التسديدات",
        // "currencySelling" =>"بيع/شراء العملات",
        "charage" => "شحن الرصيد",
    ],
    "setting"=>[
        'label'=>" تهيئه الحسابات  ",
        'navigation'=>"  تهيئة الحسابات  ",
        'single'=>" اعدادات",
    ],

    "userlogin"=>[
        'label'=>"تسجيل الدخول  ",
        'navigation'=>"تسجيل بيانات المستخدم  ",
        'single'=>" المستخدمين",
    ],

    
"operation"=>[
        'label'=>" العمليات ",
        'navigation'=>" سجل العمليات",
        'single'=>" عملية",

        'resource' => [
            "op_type" => 'نوع العملية',
            "op_staues" => ' حالة العملية',
            "notes" => ' ملاحظات',
            "mobile" => ' رقم الموبايل',
            "amount" => 'المبلغ',
            "trans_id" => 'رقم العملية',
            "op_refernce_id" => 'الرقم المرجعي',
            "createdAt" => ' تاريخ العملية',

        ],
    ],
    "operation"=>[
        'label'=>" العمليات ",
        'navigation'=>" سجل العمليات",
        'single'=>" عملية",

        'resource' => [
            "op_type" => 'نوع العملية',
            "op_staues" => ' حالة العملية',
            "notes" => ' ملاحظات',
            "mobile" => ' رقم الموبايل',
            "amount" => 'المبلغ',
            "trans_id" => 'رقم العملية',
            "op_refernce_id" => 'الرقم المرجعي',
            "createdAt" => ' تاريخ العملية',

        ],
    ],
"crdential"=>[
        'label'=>" حسابات المستخدمين ",
        'navigation'=>"حسابات المستخدمين",
        'single'=>"حساب مستخدم",
        'resource' => [
            "userId" => 'رقم المستخدم ',
            "Username" => 'اسم المستخدم',
            "password" => ' كلمة السر',
            "user_type" => ' نوع المستخدم ',
            // "amount" => 'المبلغ',
            // "trans_id" => 'رقم العملية',
            // "op_refernce_id" => 'الرقم المرجعي',
            // "createdAt" => ' تاريخ العملية',

        ],
    ],
];
