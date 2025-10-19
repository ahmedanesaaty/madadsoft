<?php

return [


    "customer"=>[
            'label'=>"العملاء",
            'single'=>"عميل",
            'navigation'=>"إدارة العملاء",
            'diposit' =>'إيداع مبلغ',
            'statement' =>'كشف حساب',
            // "title" => [
            //     "show" => "عرض المجموعة",
            //     "delete" => "حذف المجموعة",
            //     "create" => "إنشاء مجموعة",
            //     "edit" => "تعديل المحموعة",
            //     "list" => "قائمة المجموعات",
            //     "home" => "دليل المجموعات المحاسبية"
            //     ],
            'resource'=>[
                    "name"=>'إسم العميل',
                    "mobile"=>'رقم الموبايل',
                    "address"=>'العنوان',
                    "account"=>'حساب العميل', 
                    "entity"=>'الفرع',
                    "active"=>'نشط',
                    "discription"=>'الوصف',
                    "createAccount"=>'إنشاء حساب للعميل',
              //      "address"=>'',


                    ]
            ],
    
    "target"=>[
                'label'=>"الجهات",
                'single'=>"جهة",
                'navigation'=>"دليل الجهات",
                'incoming' =>'الحوالات الواردة',
                'outgoing' =>'الحوالات الصادرة',
                'statement' =>' كشف حساب',
                // "title" => [
                //     "show" => "عرض المجموعة",
                //     "delete" => "حذف المجموعة",
                //     "create" => "إنشاء مجموعة",
                //     "edit" => "تعديل المحموعة",
                //     "list" => "قائمة المجموعات",
                //     "home" => "دليل المجموعات المحاسبية"
                //     ],
                'resource'=>[
                        "name"=>'إسم الجهة',
                        "mobile"=>'رقم الموبايل',
                        "address"=>'العنوان',
                        "account"=>'حساب الجهة', 
                        "entity"=>'الفرع',
                        "active"=>'نشط',
                        "discription"=>'الوصف',
                        "district"=>'المنطقة',
                        "createAccount"=>'إنشاء حساب للجهة',
                  //      "address"=>'',
    
    
                        ]
                
    
                ],
];
