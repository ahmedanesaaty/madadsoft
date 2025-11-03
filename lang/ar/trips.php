<?php
return [
   "cluster"=>[

        'cluster'=>"نظام الرحلات ",
        'navigation'=>"نظام الرحلات ",
        'label'=>"الرحلات  ",
        'single'=>"رحلة",
        'navgroup'=>"الرحلات والمدن",

   ],
   'city'=>[
    'label'=>'دليل المدن ',
    'single'=> 'مدينة',
    'navigation'=>" دليل المدن  ",
    'resource'=>[
        'name'=>'أسم المدينة',
        // 'address'=>'الدولة',
        'desc'=>'الوصف',
        'country'=>'الدولة',
        'active'=>'تفعيل -الغاء التفعيل ',
        'Notes'=>'ملاحضات',
    ]
],
'trips'=>[
    'label'=>'دليل الرحلات ',
    'single'=> 'رحله',
    'navigation'=>" دليل الرحلات  ",
    'resource'=>[
        'Departure_City'=>' من مدينة',
        'Destination_City'=>'الى مدينة',
        'Departure_time'=>'موعد الأنطلاق',
        'Arrival_time'=>' موعد الحضور',
        'witing_time'=>' زمن الأنتظار',
        'Transportation_type'=>'نوع النقل',
        'Available_seats'=>'المقاعد المتاحة',
        'Price'=>'السعر',
        'Currency'=>'العملة',
        'Active'=>'تفعيل',

    ],
],
// Trips user Booking
'trips_booking'=>[
    'label'=>'حجوزات المستخدمين ',
    'single'=> 'الحجوزات',
    'navigation'=>" الحجوزات",
    'resource'=>[
        'Departure_City'=>' رقم الحجز ',
        'Destination_City'=>'اسم المسافر ',
        'passenger_name'=>' اسم المسافر',
        'passport_number'=>' رقم الهويه جوازسفر -باقه شخصيه-',
        'phone'=>'رقم الهاتف ',
        'status'=>'الحالة',
        'birth_date'=>'تاريخ الميلاد',
        'trip_id'=>' رقم الرحلة',
        'Price'=>'السعر',
        'Currency'=>'العملة',
        'user_name'=>'اسم المستخدم',
        'booking_number'=>'رقم الحجز',


    ],
],
// دليل أسعار الحجوزات
'BoookingBrice'=>[
    'label'=>'دليل الحجوزات والأسعار' ,
    'single'=> 'حجز ',
    'navigation'=>"أسعار الحجوزات",
    'resource'=>[
        'Date'=>'من تاريخ',
        'to_date'=>'ألى تاريخ',
        'Rebate'=>'الخصم',
        'amount'=>'المبلغ',
        'Amount_After_Rebate'=>'السعر بعد الخصم',
        'hall_name'=>'أسم القاعة',
        'Currency'=>'العملة',
        'Book_type'=>'نوع الحجز',
        'Notes'=>'ملاحضات',

    ]
],

'EventType'=>[
    'label'=>' دليل انواع المناسبات',
    'single'=> 'مناسبة',
    'navigation'=>"نوع المناسبة",
    'resource'=>[
       'hall_name'=>'أسم القاعة',
        'UUID'=>' الرقم التسلسلي',
        'Notes'=>'ملاحضات',
        'type'=>'نوع المناسبة',
    ]
],

'BookingCondation'=>[
    'label'=>'دليل الشروط ',
    'single'=> ' شروط',
    'navigation'=>"دليل الشروط",
    'resource'=>[
       'hall_name'=>'أسم القاعة',
        'UUID'=>' الرقم التسلسلي',
        'Notes'=>'ملاحضات',
       'insurance'=>'التأمين',
        'Condation'=>'الشروط',
    ]
],

'Insurance'=>[
    'label'=>'دليل التأمينات',
    'single'=> ' تأمين',
    'navigation'=>"دليل التأمينات",
    'resource'=>[
        'hall_name'=>'اسم القاعه',
        'type'=>'نوع التامين',
        'notes'=>'ملاحضات',
        'UUID'=>'الرقم التسلسلي',

    ]
],
// 'booking_number',
//         'hall_id',
//         'booking_type',
//         'event_type_id',
//         'amount',
//         'currency',
//         'advance_amount',
//         'remaining_amount',
//         // 'insurance_amount',
//         'insurance_type',
//         'notes',
//         'customer_name',
//         'customer_phone',
//         'payment_reference',
//         'is_approved',
//         'booking_date',

'hallBooking'=>[
    'label'=>'حجوزات المستخدمين',
    'single'=> 'طلب حجز',
    'navigation'=>" طلب حجز",
    'resource'=>[
        'Booking_number'=>'رقم الحجز ',
        'hall_name'=>'اسم القاعه',
        'booking_type'=>'نوع الحجز ',
        'event_type_id'=>'نوع المناسبة',
        'amount'=>'المبلغ ',
        'currency'=>'العملة',
        'advance_amount'=>'المبلغ المقدم',
        'remaining_amount'=>'المبلغ المتبقي',
        'insurance_type'=>'التأمين ',
        'customer_phone'=>'رقم الهاتف ',
        'customer_name'=>'اسم العميل',
        'payment_reference'=>'الرقم المرجعي',
        'booking_date'=>'تاريخ الحجز',
        'notes'=>'ملاحضات',
    ]
],

];
