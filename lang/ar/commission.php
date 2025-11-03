<?php

return [


    "group"=>[
        'label'=>"مجموعات العمولات",
        'single'=>"مجموعة عمولات",
        'navigation'=>"نظام العمولات",
        'commissionAction'=>"تحديد العمولات",

        'resource'=>[
                "name"=>'اسم المجموعه',
                "type"=>'نوعها',
                "exportType"=>'صرف وتصدير',
                "importType"=>'قبض وتوريد',
                "bigAmount"=>'نسبة عمولة المبالغ الكبيرة',
                "commissionTable"=>'جدول المبالغ',
                "toAmount"=>'إلى مبلغ',
                "commissionAmount"=>'مبلغ العمولة',
                "addNewAmount"=>'إضافة مبلغ ',
                "discription"=>'الوصف',
                ]
        ],
        "action"=>[

            "importCommission"=>"عمولات القبض والتوريد",
            "exportCommission"=>"عمولات الصرف والتصدير",
            "importComGroup"=>"مجموعة  العمولات",
            "exportComGroup"=>"مجموعة العمولات",
            "customize"=>"تخصيص جدول العمولات",
           "clearCustom"=>"مسح الاعداد المخصص",
           "calc"=>"حساب قيمة العمولة",

        ],
];