<?php

return [
    'messages' => [
        'group' => 'إدارة المحافظ',
        'wallets' => [
            'title' => 'المحافظ',
            'columns' => [
                'user' => 'المستخدم',
                'balance' => 'الرصيد',
                'created_at' => 'تاريخ الإنشاء',
            ],
        ],
        'transactions' => [
            'title' => 'التحويلات', // Added title for transactions
             'single' => 'التحويل',
            'columns' => [
                'uuid' => 'المعرف الفريد',
                'user' => 'المستخدم',
                'type' => 'النوع',
                'amount' => 'المبلغ',
                'confirmed' => 'مؤكد',
                'created_at' => 'تاريخ الإنشاء',
                'wallet' => 'رقم المحفظة',
                'm' => 'بيانات إضافية',
            ],
        ],
    ],
    'mada' => [
        'currency' => [
            'resource' => [
                'code' => 'رمز العملة',
            ],
        ],
    ],
];
