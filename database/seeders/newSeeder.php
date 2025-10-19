<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class newSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('offers')->delete();
        $data = [
            [
                'offerId' => 'A64329',
                'offer_price' => '479',
                'offer_typ' => '0',
                'offer_line' => '0',
                'offer_nameAr' => 'مزايا الأسبوعية',
                'offer_nameEn' => 'مزايا الأسبوعيه',
                'offer_dept' => '3G'
            ],

            [
                'offerId' => 'A38394',
                'offer_price' => '1300',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة+برمجة',
                'offer_nameAr' => 'مزايا الشهريه-دفع مسبق',
                'offer_nameEn' => ' Mazaya_Prepaid',
                'offer_dept' => '3G'

            ],
            
            [
                'offerId' => 'A75328',
                'offer_price' => '2500',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة+برمجة',
                'offer_nameAr' => 'مزايا ماكس الشرية',
                'offer_nameEn' => 'Mazaya_Max',
                'offer_dept' => '3G'
            ],

            // [
            //     'offerId' => 'A300068',
            //     'offer_price' => '123',
            //     'offer_typ' => 'دفع مسبق',
            //     'offer_line' => 'شريحة',
            //     'offer_nameAr' => 'تفعيل خدمة الأنترنت3G',
            //     'offer_nameEn' => 'Perpaid Evdo'
            // ],

            [
                'offerId' => 'A69329',
                'offer_price' => '500',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقة 150 ميجا دفع مسبق شريحة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => '3G'
            ],

            [
                'offerId' => 'A69330',
                'offer_price' => '900',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه 300 ميجابايت دفع مسبق شريحة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69331',
                'offer_price' => '1300',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه 450 ميجابايت دفع مسبق شريحة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69337',
                'offer_price' => '1300',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'برمجة',
                'offer_nameAr' => 'باقه 450 ميجابايت دفع مسبق شريحة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69338',
                'offer_price' => '1800',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه 700 ميجابايت دفع مسبق شريحة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69344',
                'offer_price' => '1800',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'برمجة',
                'offer_nameAr' => 'باقه 700 ميجابايت دفع مسبق شريحة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69339',
                'offer_price' => '3300',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريجة',
                'offer_nameAr' => 'باقه 1500 ميجابايت دفع مسبق شريحة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69345',
                'offer_price' => '3300',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'برمجة',
                'offer_nameAr' => 'باقه 1500 ميجابايت دفع مسبق برمجة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69340',
                'offer_price' => '4500',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه 3 جيجابايت دفع مسبق شريحة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69346',
                'offer_price' => '4500',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'برمجة',
                'offer_nameAr' => 'باقه 3 جيجابايت دفع مسبق برمجة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69341',
                'offer_price' => '7000',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه 5 جيجابايت دفع مسبق شريحة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69347',
                'offer_price' => '7000',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'برمجة',
                'offer_nameAr' => 'باقه 5 جيجابايت دفع مسبق برمجة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69342',
                'offer_price' => '9000',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه 7 جيجابايت دفع مسبق شريحة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69348',
                'offer_price' => '9000',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'برمجة',
                'offer_nameAr' => 'باقه 7 جيجابايت دفع مسبق برمجة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69343',
                'offer_price' => '15000',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه 15 جيجابايت دفع مسبق شريحة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69349',
                'offer_price' => '15000',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'برمجة',
                'offer_nameAr' => 'باقه 15 جيجابايت دفع مسبق برمجة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69343',
                'offer_price' => '15000',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه 15 جيجابايت دفع مسبق شريحة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A69349',
                'offer_price' => '15000',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'برمجة',
                'offer_nameAr' => 'باقه 15 جيجابايت دفع مسبق برمجة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => 'Net3G'
            ],

            [
                'offerId' => 'A88337',
                'offer_price' => '400',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه مزايا فورجي 1 جيجا اليومية دفع مسبق',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => '4G'
            ],

            [
                'offerId' => 'A88336',
                'offer_price' => '1400',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه مزايا فورجي 2 جيجا الاسبوعية دفع مسبق',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => '4G'
            ],

            [
                'offerId' => 'A88335',
                'offer_price' => '2400',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه مزايا فورجي 4 جيجا الشهرية دفع مسبق',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => '4G'
            ],

            [
                'offerId' => 'A88332',
                'offer_price' => '2400',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه مزايا فورجي 6 جيجا الشهرية دفع مسبق',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => '4G'
            ],

            [
                'offerId' => 'A88333',
                'offer_price' => '4400',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه مزايا فورجي 12 جيجا الشهرية دفع مسبق',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => '4G'
            ],

            [
                'offerId' => 'A88334',
                'offer_price' => '9000',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه مزايا فورجي 25 جيجا الشهرية دفع مسبق',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => '4G'
            ],

            [
                'offerId' => 'A5533822',
                'offer_price' => '2000',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه سوير فورجي الشهرية دفع مسبق شريحة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => '4G'
            ],

            [
                'offerId' => 'A4990004',
                'offer_price' => '400',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه مزايا فورجي فولتي اليومية دفع مسبق 1جيجانت 40 رسالة 40 دقيقة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => '4G'
            ],

            [
                'offerId' => 'A4990005',
                'offer_price' => '1400',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه مزايا فورجي فولتي الاسبوعية دفع مسبق 2جيجانت 200 رسالة 200 دقيقة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => '4G'
            ],

            [
                'offerId' => 'A4990006',
                'offer_price' => '2400',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه مزايا فورجي فولتي الشهرية دفع مسبق 4جيجانت 300 رسالة 300 دقيقة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => '4G'
            ],

            [
                'offerId' => 'A88441',
                'offer_price' => '3500',
                'offer_typ' => 'دفع مسبق',
                'offer_line' => 'شريحة',
                'offer_nameAr' => 'باقه مزايا فورجي  الشهرية دفع مسبق 4جيجانت 500 رسالة 1000 دقيقة',
                'offer_nameEn' => 'Perpaid Evdo',
                'offer_dept' => '4G'
            ],

            [
                'offer_nameEn' => 'Hadaya_postpaid',
                'offer_nameAr' => 'هدایا-الشهریة',
                'offer_line' => 'شريحة + برمجة',
                'offer_typ' => 'فوترة',
                'offer_price' => 1500,
                'offerId' => 'A68329',
                'offer_dept' => '3G'
            ],
            // [
            //     'offer_nameEn' => 'Mazaya_weekly',
            //     'offer_nameAr' => 'مزايا الاسبوعية',
            //     'offer_line' => 'شريحة + برمجة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 0,
            //     'offerId' => 'A64329',
            // ],

            [
                'offer_nameEn' => 'Hadaya_postpaid',
                'offer_nameAr' => 'هدایا فتره الاسبوعية',
                'offer_line' => 'شريحة + برمجة',
                'offer_typ' => 'فوترة',
                'offer_price' => 600,
                'offerId' => 'A44330',
                'offer_dept' => '3G'
            ],
            [
                'offer_nameEn' => 'Hadaya_postpaid',
                'offer_nameAr' => 'هدایا فوترة 250',
                'offer_line' => 'شريحة + برمجة',
                'offer_typ' => 'فوترة',
                'offer_price' => 250,
                'offerId' => 'A66328',
                'offer_dept' => '3G'
            ],
            // [
            //     'offer_nameEn' => 'Mazaya_Max',
            //     'offer_nameAr' => 'هدایا ماكس الشهریة للتوزیة',
            //     'offer_line' => 'شريحة + برمجة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 2000,
            //     'offerId' => 'A75328',
            //     'offer_dept' => '3G'
            // ],
            // [
            //     'offer_nameEn' => 'Hadaya_Max_Postpaid',
            //     'offer_nameAr' => 'هدایا ماكس الشهریة للتوزیة',
            //     'offer_line' => 'شريحة + برمجة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 3000,
            //     'offerId' => 'A76328',

            // ],
            // [
            //     'offer_nameEn' => 'Activate Internet Service',
            //     'offer_nameAr' => 'تفعيل خدمة الانترنت',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 1,
            //     'offerId' => 'A83001',
            // ],
            // [
            //     'offer_nameEn' => 'EVDO For iPhone',
            //     'offer_nameAr' => 'تفعيل خدمة الانترنت -- برمجة (3G)',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 1,
            //     'offerId' => 'A300007',
            // ],

            // [
            //     'offer_nameEn' => 'Personal EVDO & 1x',
            //     'offer_nameAr' => 'تفعيل خدمة الانترنت (3G) برمجة',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 1,
            //     'offerId' => 'A300009',
            // ],

            // [
            //     'offer_nameEn' => 'madaPhone (EVDO) 150MB_Postpaid',
            //     'offer_nameAr' => 'باقه 150 ميجا',
            //     'offer_line' => 'شريحة + برمجة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 500,
            //     'offerId' => 'A69351',
            // ],
            // [
            //     'offer_nameEn' => 'madaPhone (EVDO) 300MB_Postpaid',
            //     'offer_nameAr' => 'باقه 300 ميجا',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 900,
            //     'offerId' => 'A69352',
            // ],
            // [
            //     'offer_nameEn' => 'iPhone(EVDO) 300MB_Postpaid',
            //     'offer_nameAr' => 'باقه 300 ميجا',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 900,
            //     'offerId' => 'A69362',
            // ],
            // [
            //     'offer_nameEn' => 'madaPhone (EVDO) 450MB_Postpaid',
            //     'offer_nameAr' => 'باقه 450 ميجا',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 1300,
            //     'offerId' => 'A69354',
            // ],
            // [
            //     'offer_nameEn' => 'iPhone(EVDO) 450MB_Postpaid',
            //     'offer_nameAr' => 'باقه 450 ميجا',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 1300,
            //     'offerId' => 'A69363',
            // ],
            // [
            //     'offer_nameEn' => 'madaPhone (EVDO) 700MB_Postpaid',
            //     'offer_nameAr' => 'باقه 700 ميجا',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 1800,
            //     'offerId' => 'A69355',
            // ],
            // [
            //     'offer_nameEn' => 'iPhone(EVDO) 700MB_Postpaid',
            //     'offer_nameAr' => 'باقه 700 ميجا',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 1800,
            //     'offerId' => 'A69364',
            // ],
            // [
            //     'offer_nameEn' => 'madaPhone (EVDO) 3GB_Postpaid',
            //     'offer_nameAr' => 'باقه 3 جيجا',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 4500,
            //     'offerId' => 'A69357',
            // ],

            // [
            //     'offer_nameEn' => 'iPhone(EVDO) 3GB_Postpaid',
            //     'offer_nameAr' => 'باقه 3 جيجابايت - برمجة',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 4500,
            //     'offerId' => 'A69366',
            // ],
            // [
            //     'offer_nameEn' => 'madaPhone (EVDO) 5GB_Postpaid',
            //     'offer_nameAr' => 'باقه 5 جيجابايت - فوترة - برمجة',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 7000,
            //     'offerId' => 'A69358',
            // ],
            // [
            //     'offer_nameEn' => 'iPhone(EVDO) 5GB_Postpaid',
            //     'offer_nameAr' => 'باقه 5 جيجابايت - فوترة - برمجة',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 7000,
            //     'offerId' => 'A69367',
            // ],
            // [
            //     'offer_nameEn' => 'madaPhone (EVDO) 7GB_Postpaid',
            //     'offer_nameAr' => 'باقه 7 جيجابايت - فوترة - برمجة',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 9000,
            //     'offerId' => 'A69359',
            // ],
            // [
            //     'offer_nameEn' => 'iPhone(EVDO) 7GB_Postpaid',
            //     'offer_nameAr' => 'باقه 7 جيجابايت - فوترة - برمجة',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 9000,
            //     'offerId' => 'A69368',
            // ],
            // [
            //     'offer_nameEn' => 'madaPhone (EVDO) 15GB_Postpaid',
            //     'offer_nameAr' => 'باقه 15 جيجابايت - فوترة - برمجة',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 15000,
            //     'offerId' => 'A69360',
            // ],
            // [
            //     'offer_nameEn' => 'iPhone(EVDO) 15GB_Postpaid',
            //     'offer_nameAr' => 'باقه 15 جيجابايت - فوترة - برمجة',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 15000,
            //     'offerId' => 'A69369',
            // ],
            // [
            //     'offer_nameEn' => 'InternetAccess(EVDO) 300MB_Postpaid',
            //     'offer_nameAr' => 'باقه 300 ميجا- خدمة الانترنت',
            //     'offer_line' => 'شريحة',
            //     'offer_typ' => 'فوترة',
            //     'offer_price' => 920,
            //     'offerId' => 'A69379',
            // ],

            // ['offerId' => 'A5533822', 'offer_price' => '2000',
            // 'offer_line' => 'دفع مسبق','offer_line' => 'شريحة',
            // 'offer_nameAr' => '   باقه سوير فورجي الشهرية دفع مسبق شريحة ',
            // 'offer_nameEn' => 'Perpaid Evdo'
            // ],



            // ['offerId' => '', 'offer_price' => '',
            // 'offer_line' => '','offer_line' => '',
            // 'offer_nameAr' => '','offer_nameEn' => ''
            // ],
            // ['offerId' => '', 'offer_price' => '',
            // 'offer_typ' => '','offer_line' => '',
            // 'offer_nameAr' => '','offer_nameEn' => ''
            // ],

            // ['offerId' => '', 'offer_price' => '',
            // 'offer_typ' => '','offer_line' => '',
            // 'offer_nameAr' => '','offer_nameEn' => ''
            // ],

            // ['offerId' => '', 'offer_price' => '',
            // 'offer_typ' => '','offer_line' => '',
            // 'offer_nameAr' => '','offer_nameEn' => ''
            // ],
        ];

        DB::table('offers')->insert($data);
    }
}
