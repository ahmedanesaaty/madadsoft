<?php
return [

    'link' => [
        'navigation' => 'ربط واتس اب',
        'title' => 'ربط واتس اب مع النظام',
        'subtitle' => 'اربط واتس اب بالهاتف عبر QR وأدر المجموعات والعملاء',
        'beta' => 'جاهز للربط عبر المزود',
        'credentials' => 'بيانات الدخول (تظهر للعرض فقط)',
        'username' => 'اسم المستخدم',
        'password' => 'كلمة المرور',
        'password_hint' => 'هذه الحقول للعرض فقط ولا يمكن تعديلها من هنا',
        'country_code' => 'مفتاح الدولة',
        'owner_number' => 'رقم المالك',
        'owner_number_hint' => 'أدخل رقم الواتس الذي سيستقبل الجلسة (مثال: 7XXXXXXXX)',
        'qr_title' => 'رمز QR لتسجيل الدخول في واتس اب ويب',
        'qr_placeholder' => 'سيظهر رمز QR هنا بعد الضغط على ربط واتس اب',
        'qr_loading' => 'جاري جلب رمز QR ...',
        'qr_help' => 'افتح واتس اب > الأجهزة المرتبطة > اربط جهازًا > امسح رمز QR الظاهر.',
        'groups_manage' => 'إدارة المجموعات',
        'groups_all' => 'المجموعات',
        'group_members' => 'أعضاء المجموعة',
        'customers_manage' => 'إدارة العملاء (القائمة البيضاء)',
        'whitelist' => 'القائمة البيضاء',
        'actions' => [
            'link_whats' => 'ربط واتس اب',
            'unlink_whats' => 'فصل الجلسة (QR)',
            'refresh' => 'تحديث',
            'save' => 'حفظ',
            'update' => 'تحديث',
            'open' => 'فتح',
            'status' => 'الحالة',
'session_id' => 'معرّف الجلسة',
'linked_to' => 'مربوط بالرقم',

        ],
    ],

    "contact"=>[

            'account_create_title'  => 'إنشاء حساب فرعي',
    'account_modal_action'  => 'إضافة حساب',

        'label'=>"واتس العملاء",
        'single'=>"رقم واتس عميل",
        'navigation'=>"ارقام واتس اب",
        "name"=>'اسم العميل',
        "mobile"=>'رقم الواتس',
        "active"=>'نشط',
        'account'=> 'الحساب',
        'name_teller_account'=> 'اسم صاحب الصرافه',
        'transfer_type'=> 'نوع ارسالة',
        'transfer_type_1'=> 'قبض حوالة',
        'transfer_type_2'=> 'توريد حوالة',
        'currency'=> 'العملة ارسالة',
        'target'=> ' الجهة ارسالة',


        'fields' => [
        'account_name'     => 'اسم الحساب',
        'account_code'     => 'رقم الحساب',
        'account_currency' => 'عملة الحساب',
    ],

    // رسائل الأخطاء المخصّصة
    'errors' => [
        'missing_entity' => 'تعذّر تحديد الجهة الحالية.',
        'code_unique'    => 'رقم الحساب مستخدم مسبقًا ضمن نفس الجهة.',
    ],
       // "name"=>'',
    ],


'expr_alias' => [
    'navigation' => 'تعابير بديلة',
    'label'      => 'تعابير بديلة',
    'single'     => 'تعبير بديل',

    'fields' => [
        'kind'     => 'نوع تعبير',
        'original' => 'تعبير أصلي',
        'alias'    => 'تعبير بديل',
        'active'   => 'نشط',
        'priority' => 'الأولوية',
    ],
    'kinds' => [
        'account'  => 'حساب',
        'currency' => 'عملة',
        'target'   => 'جهة',
    ],
    'actions' => [
        'add_to_table' => 'إضافة إلى الجدول',
        'edit'         => 'تعديل',
        'delete'       => 'حذف',
    ],
],



   'transfer' => [
        'label'        => 'حوالات العملاء',
        'single'       => 'حوالة عميل',
        'navigation'   => 'حوالات واتس',

        'recName'      => 'اسم المستلم',
        'recMobile'    => 'موبايل المستلم',
        'contact'      => 'توريد من',
        'whatsAccount' => 'رقم الواتس',
        'currency'     => 'العملة',
        'senderName'   => 'المرسل',
        'target'       => 'الجهة',
        'note'         => 'ملاحظات',
        'orgMsg'       => 'الرسالة الكاملة',
        'city'         => 'مكان إصدار الرسالة',
        'amount'       => 'المبلغ',
        'status'       => 'الحالة',
        'created_at'   => 'تاريخ الإرسال',
        'updated_at'   => 'تاريخ التحديث',

        'transferType' => 'نوع المستند',
        'docType' => [
            'receipt' => 'قبض',
            'deposit' => 'توريد',
        ],

        'exportPdf'  => 'تصدير PDF',
        'invoicePdf' => 'فاتورة PDF',
    ],


];
