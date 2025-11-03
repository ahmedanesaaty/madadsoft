<?php

return [


    "country"=>[
            'label'=>"الدول",
            'single'=>"دولة",
            'navigation'=>"دليل الدول ",
            'resource'=>[
                    "name"=>'إسم الدولة',
                    "code"=>'كود الدولة (حرفين) ',
                    "discription"=>'الوصف',
                    ]
            ],
  "city"=>[
                'label'=>"المدن",
                'single'=>"مدينة",
                'navigation'=>"دليل المدن ",
                'resource'=>[
                        "name"=>'إسم المدينة',
                        "country"=>' الدولة',
                        "discription"=>'الوصف',
                        ]
                ],
   "district"=>[
                'label'=>"المناطق",
                    'single'=>"منطقة",
                    'navigation'=>"دليل المناطق ",
                    'resource'=>[
                            "name"=>'إسم المنطقة',
                            "city"=>' المدينة',
                            "discription"=>'الوصف',
                            ]
                    ],
    
        ];