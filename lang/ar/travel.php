<?php
return [
    "cluster" => [
        'label' => "السفريات",
        'single' => "سفريات",
        'plural' => "السفريات",
        'navigation' => "نظام السفريات",
        'breadcrumb' => "السفريات",
        'navgroup' => "إدارة السفريات",
        'description' => "إدارة الرحلات والحجوزات والمدن",
    ],
    
    "trips" => [
        'label' => 'دليل الرحلات',
        'single' => 'رحلة',
        'navigation' => "دليل الرحلات",
        'resource' => [
            'Departure_City' => 'من مدينة',
            'Destination_City' => 'إلى مدينة',
            'Departure_time' => 'موعد الانطلاق',
            'Arrival_time' => 'موعد الوصول',
            'witing_time' => 'زمن الانتظار',
            'Transportation_type' => 'نوع النقل',
            'Available_seats' => 'المقاعد المتاحة',
            'Price' => 'السعر',
            'Currency' => 'العملة',
            'Active' => 'تفعيل',
        ],
    ],
    
    "cities" => [
        'label' => 'دليل المدن',
        'single' => 'مدينة',
        'navigation' => "دليل المدن",
        'resource' => [
            'name' => 'اسم المدينة',
            'desc' => 'الوصف',
            'country' => 'الدولة',
            'active' => 'تفعيل - إلغاء التفعيل',
            'Notes' => 'ملاحظات',
        ]
    ],
    
    "bookings" => [
        'label' => 'حجوزات المستخدمين',
        'single' => 'حجز',
        'navigation' => "الحجوزات",
        'resource' => [
            'booking_number' => 'رقم الحجز',
            'passenger_name' => 'اسم المسافر',
            'passport_number' => 'رقم الهوية/جواز السفر',
            'phone' => 'رقم الهاتف',
            'status' => 'الحالة',
            'birth_date' => 'تاريخ الميلاد',
            'trip_id' => 'رقم الرحلة',
            'Price' => 'السعر',
            'Currency' => 'العملة',
            'user_name' => 'اسم المستخدم',
        ],
    ],
    
    "prices" => [
        'label' => 'أسعار الرحلات',
        'single' => 'سعر',
        'navigation' => "أسعار الرحلات",
        'resource' => [
            'Date' => 'من تاريخ',
            'to_date' => 'إلى تاريخ',
            'Rebate' => 'الخصم',
            'amount' => 'المبلغ',
            'Amount_After_Rebate' => 'السعر بعد الخصم',
            'Currency' => 'العملة',
            'Notes' => 'ملاحظات',
        ]
    ],
];
