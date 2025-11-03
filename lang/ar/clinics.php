<?php
return [
   "clinics"=>[

        'cluster'=>"نظام العيادات ",
        'navigation'=>" نظام العيادات الطبيه",
        'label'=>"دليل العيادات ",
        'single'=>" دليل العيادات",
        'user'=>" دليل الحجوزات المستخدم ",
        'Admin'=>" دليل العيادات",
   ],
   'clinic'=>[
    'label'=>'دليل العيادات الطبية',
    'single'=> 'عيادة',
    'navigation'=>" دليل العيادات  ",
    'resource'=>[
        'name'=>'أسم العيادة',
        'doctor_name'=>'أسم الدكتور',
        'address'=>'العنوان',
        'mobile'=>'الهاتف',
        'contact_person'=>'الشخص المسؤول',
        'city'=>'المدينة',
        'photo'=>'الصورة',
        'about_halls'=>'عن القاعة',
        'Gallary'=>'اضافه عدة صور',
        'Vidio'=>'توضيحي فيديو',
        'Condations'=>'الشروط ',
        'Notes'=>'ملاحضات',
    ]
],

// دليل أسعار الحجوزات
'BoookingBrice'=>[
    'label'=>'دليل الحجوزات ' ,
    'single'=> 'حجز ',
    'navigation'=>" الحجوزات",
    'resource'=>[
        'BookNumber'=>'رقم الحجز',
        'clinic_name'=>'أسم العيادة',
        'rotation'=>'المناوبة',
        'sh_from_time'=>'   من الساعة : ' ,
        'sh_to_time'=>'   الى الساعة : ',
        // 'shf2_from_time'=>' من الساعة',
        // 'shf2_to_time'=>'ألى الساعة',

        'shift1'=>'  الفترة الأولى',
        'shift2'=>'  الفترة الثانية',
        'weekend'=>'  أيام الأجازة ',
        'has_shift2'=>' لدية فترة ثانية ',

        'Rebate'=>'الخصم',
        'payment_code'=>'كود الدفع',
        'amount'=>'المبلغ',
        // 'Amount_After_Rebate'=>'السعر بعد الخصم',
        'Book_type'=>'نوع الحجز',
        'Notes'=>'ملاحضات',

    ]
],
// دليل أسعار حجوزات المستخدم
'BoookingUser'=>[
    'label'=>'شاشة حجوزات المستخدمين  ' ,
    'single'=> ' حجز موعد',
    'navigation'=>"الحجوزات",
    'resource'=>[
        'pation_name'=>' أسم المريض',
        'clinic_name'=>' أسم العيادة',
        'booktype'=>'نوع الحجز ',
        'emergency'=>'معاينة ',
        'followup'=>'مراجعة',
        'date'=>'تاريخ الحجز',
        'rotation'=>'المناوبة',
        'from_time'=>' من الساعة',
        'to_time'=>'ألى الساعة',
        'shift_time'=>'أوقات الدوام',
        'Rebate'=>'الخصم',
        'amount'=>'المبلغ',
        'payment_code'=>'كود الدفع',
        // 'Book_type'=>'نوع الحجز',
        'Notes'=>'ملاحضات',
    ]
],
// 'emergency' => 'Emergency',
// 'followup' => 'Follow-up'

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
    'label'=>' نافذة الحجز',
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
