<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    |
    | الإعدادات العامة لحزمة barryvdh/laravel-dompdf.
    | تم تجهيزها لدعم العربية وخط Tajawal مع توجيه RTL.
    |
    */
    'show_warnings'  => false,   // عدم إظهار تحذيرات dompdf كمخالفات
    'public_path'    => null,    // المسار العام (اتركه null عادةً)
    'convert_entities' => true,  // تحويل الكيانات (€, £, ...)

    /*
    |--------------------------------------------------------------------------
    | Dompdf Options
    |--------------------------------------------------------------------------
    |
    | أغلب هذه المفاتيح تُمرَّر مباشرة إلى Dompdf\Options.
    |
    */
    'options' => [

        /*
         * مجلد الخطوط ومجلد كاش الخطوط
         * ضع ملفات TTF في storage/fonts/
         */
        'font_dir'   => storage_path('fonts'),
        'font_cache' => storage_path('fonts'),

        /*
         * المجلد المؤقت (للصور/العمليات المؤقتة)
         */
        'temp_dir'   => sys_get_temp_dir(),

        /*
         * تقييد dompdf لقراءة الملفات المحلية ضمن هذا الجذر فقط
         */
        'chroot'     => realpath(base_path()),

        /*
         * البروتوكولات المسموحة لتحميل الموارد
         */
        'allowed_protocols' => [
            'data://'  => ['rules' => []],
            'file://'  => ['rules' => []],
            'http://'  => ['rules' => []],
            'https://' => ['rules' => []],
        ],

        /*
         * ملف لوق إضافي (اتركه null إن لم تحتج)
         */
        'artifactPathValidation' => null,
        'log_output_file'        => null,

        /*
         * تفريع الخطوط لتصغير حجم الملف (مستحسن)
         */
        'enable_font_subsetting' => true,

        /*
         * نوع الوسيط الافتراضي عند التصيير (screen/print)
         */
        'default_media_type' => 'screen',

        /*
         * حجم الورق والاتجاه الافتراضي
         */
        'default_paper_size'        => 'a4',
        'default_paper_orientation' => 'portrait',

        /*
         * الخط الافتراضي (مُسجّل أدناه في مصفوفة fonts)
         */
        'default_font' => 'tajawal',

        /*
         * DPI الافتراضي للصور
         */
        'dpi' => 96,

        /*
         * تشغيل PHP المضمّن داخل <script type="text/php"> (غير مستحسن أمنيًا)
         */
        'enable_php' => false,

        /*
         * السماح بالوصول للموارد البعيدة (صور/CSS من الإنترنت)
         * اجعلها true إذا كنت تستخدم شعارات أو خطوط/صور خارجية.
         */
        'enable_remote' => false,

        /*
         * استثناءات للمضيفين البعيدين المسموحين (اترك null للسماح للجميع)
         */
        'allowed_remote_hosts' => null,

        /*
         * ارتفاع الخط بالنسبة للسطر (قيمة قريبة من المتصفحات)
         */
        'font_height_ratio' => 1.1,

        /*
         * HTML5 parser — في إصدارات حديثة مفعّل ضمنيًا، إبقائه true لا يضر
         */
        'enable_html5_parser' => true,

        /*
         * تسجيل عائلات الخطوط المخصصة (تاجوال + أميري)
         * لاحظ: نستخدم مسارات مطلقة للملفات داخل storage/fonts
         */
        'fonts' => [
            'tajawal' => [
                'R'  => storage_path('fonts/Tajawal-Regular.ttf'),
                'B'  => storage_path('fonts/Tajawal-Bold.ttf'),
                // 'I' => storage_path('fonts/Tajawal-Italic.ttf'), // إن توفر
                // 'BI'=> storage_path('fonts/Tajawal-BoldItalic.ttf'), // إن توفر
            ],
            'amiri' => [
                'R'  => storage_path('fonts/Amiri-Regular.ttf'),
                'B'  => storage_path('fonts/Amiri-Bold.ttf'),
                // 'I' => storage_path('fonts/Amiri-Italic.ttf'),
                // 'BI'=> storage_path('fonts/Amiri-BoldItalic.ttf'),
            ],
        ],
    ],
];
