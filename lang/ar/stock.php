<?php

return[


    "doc"=>[

            'label'=>"مستند مخزني",
            'single'=>"مستند مخزني",
            'navigation'=>" المستندات المخزنية",
            "itemName"=>"إسم الصنف",
           "items"=>"الأصناف",
            "itemCode"=>"كود الصنف",
             "location"=>"المخزن",
             "ref"=>"المرجع",
            "itemCost"=>" تكلفة الوحدة",
            "totalCost" =>"الإجمالي",
            "metric" =>"الوحدة",
             "set"=>"تفاصيل المستند",
            "itemQty"=>"الكمية",
            "addItem"=>"  إضافة صنف",
            "emptyItem"=>"لايوجد اصناف ",
            "opeining"=>"مخزون افتتاحي",
            "adjustment"=>"تسوية مخزون",
            'transactionDate' =>"تاريخ السند",
            'transactionType' =>" نوع السند ",
            "transactionDescription"=>"البيان",

             ],
    "opening"=>[
            'label'=>"قيد مخزون افتتاحي",
            'single'=>" قيد مخزون افتتاحي",
            'navigation'=>"قيود المخزون الافتتاحي",
    ],
    "receipt"=>[
        'label'=>"أمر توريد مخزني",
        'single'=>" أمر توريد مخزني",
        'navigation'=>"أوامر  التوريد المخزني",
],
"delivery"=>[
    'label'=>"أمر صرف مخزني",
    'single'=>" أمر صرف مخزني",
    'navigation'=>"أوامر  الصرف المخزني",
],

"adjust"=>[
    'label'=>"تسوية مخزون",
    'single'=>"تسوية مخزون",
    'navigation'=>" التسويات المخزنية",
],

    "item"=>[

            'label'=>"الاصناف",
            'single'=>"صنف",
            'navigation'=>"تهيئة الأصناف",
            "name"=>"إسم الصنف",
            "category"=>"مجموعةالصنف",
            "type"=>"نوع الصنف",
            "typeProduct"=>"سلعي",
            "typeService"=>"خدمي",
            "cost"=>"سعر الشراء",
            "price"=>"سعر البيع",
            "tax"=>"ضريبة الصنف",
            "metric"=>"وحدة قياس الصنف",
            "discription"=>"وصف الصنف",
            "image"=>"صورة الصنف",
            "code"=>"الباركود",
            'notax' =>"معفي من الضريبة",
             ],
     "category"=>[

                'label'=>"مجموعات الاصناف",
                'single'=>"مجموعة",
                'navigation'=>"تهيئة المجموعات",
                "name"=>"إسم المجموعة",
                "code"=>"الكود(3 احرف)",
                "discription"=>"وصف المجموعة",

             ],

   "metric"=>[

        'label'=>"وحدات القياس",
        'single'=>"وحدة قياس",
        'navigation'=>"تهيئة وحدات القياس",

        "name"=>"اسم الوحدة ",
        "symbol"=>"الرمز ",

        // "name"=>"",

            ],


    "location"=>[

                'label'=>"المخازن",
                'single'=>"مخزن",
                'navigation'=>"تهيئة المخازن",
                "name"=>"اسم المخزن",
                "discription"=>"معلومات اضافية",
                "account"=>"حساب المخزون",


            ],
"tax" =>[
    
    'label'=>"الضرائب",
    'single'=>"ضريبة",
    'navigation'=>"تهئية الضرائب",
    "name"=>"اسم الضريبة",
    "rate"=>"نسبة الضريبة",
    "rateHint"=>" نسبة الضريبة بالعلامة العشرية 0.05",

],

    "supplier"=>[

                'label'=>"الموردون",
                'single'=>"مورد",
                'navigation'=>"تهيئة الموردون",
                "name"=>"الاسم",

                "address"=>"العنوان",

                "contact"=>"",

            ],
];