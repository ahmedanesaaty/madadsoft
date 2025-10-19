<?php

return [

    "operation"=>[

        "selling"=>'تفاصيل البيع',
        'buying' =>'تفاصيل الشراء'
    ],
    "exchange"=>[

    'label'=>"اسعار بيع وشراء العملات",
    'single'=>" سعر البيع والشراء",
    'navigation'=>"أسعار البيع /الشراء",


    "currency" =>'من ',
    "toCurrency" =>'إلى',

    
    "selling" =>'سعر البيع',

    "buying" =>'سعر الشراء',
     "entity" =>'الشركة /الفرع',

     "sellingHelper" =>'سعر البيع مقابل ال:currency ',
     "buyingHelper" =>'سعر الشراء مقابل ال:currency ',


    // "currency" =>'',




    ],
   

    "sell"=>[

        'label'=>" بيع العملات",
        'single'=>"بيع عملة ",
        'navigation'=>" بيع العملات ",
             "cash"=>' نقدأ',
             "fromAccount"=>' من حساب',
            "receiptType"=>'نوع العملية',
            "amount"=>'المبلغ ',
            "currency"=>'العملة',
            "costAmount"=>'القيمة',
            "costCurrency"=>'عملة القيمة',
            "operationDate"=>'تاريخ العملية',
            "account"=>'الحساب',
            "customerName"=>'اسم العميل',
            "customerMobile"=>'تلفون العميل',
            "identityType"=>'نوع الهوية ',
            "identityId"=>'رقم الهوية',
            "purpose"=>'غرض البيع',
            "note"=>'ملاحظات',
            "moneyResource"=>'مصدر الاموال',
            "exchangeRate"=>'سعر البيع',
              'entity' =>'الفرع ',
              'user' =>'المستخدم',
              'accountType' =>' نقد/من حساب',
              "otherInfo" =>'معلومات اضافية',
            //  'doc' =>'رقم السند',
            //  'refDoc' =>'الرقم المرجعي',

            //  'state' =>'حاله الحواله',
            //   'created' =>'تاريخ الانشاء',
            //  'entity' =>'',

       ],
       "buy"=>[

        'label'=>"شراء العملات",
        'single'=>"شراء عملة ",
        'navigation'=>" شراء العملات ",

        "exchangeRate"=>'سعر الشراء',

    ],
      "purpose" =>[
        'label'=>"اغراض البيع والشراء",
        'single'=>" غرض بيع ",
        'navigation'=>"دليل اغراض البيع /الشراء",
        'name' =>'إسم الغرض',
      ],
      "identity" =>[
        'label'=>"انوع الهويات",
        'single'=>"هوية",
        'navigation'=>" دليل انواع الهويات  ",
        'name' =>'اسم نوع الهوية',
      ],

];

?>