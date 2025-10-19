<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class YouOffersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('you_offers')->delete();

        $data = [

            [
                'name' => 'باقه السعر الموحد سمارت فورجي الاسبوعيه',
                'price' => 2251,
                'unified_code' => 'mada4Giga_4G_PRE',
                'fueture' => '4 جيجا'
            ],

            [
                'name' => 'باقه السعر الموحد سمارت فورجي اليةمية',
                'price' => 1827,
                'unified_code' => 'mada3Giga_4G_PRE',
                'fueture' => '3 جيجا'
            ],

            [
                'name' => 'وفر 9 جيجا فورجي',
                'price' => 3485,
                'unified_code' => 'Waffer_9G_4G_PRE',
                'fueture' => '9 جيجا'
            ],
            [
                'name' => ' مكس 30 جيجا فورجي ',
                'price' => 14714,
                'unified_code' => 'Mix30Giga4G_PRE',
                'fueture' => '30جيجا 350 اتصال  350رسالة   '
            ],

            [

                'name' => 'باقة سوا 300 السعر الموحد',
                'price' => 2904,
                'unified_code' => 'Sawa_300_PRE',
                'fueture' => '500 net- 300  sms- 300 call'
            ],
            [

                'name' => 'باقات هلال 3جيجا فورجي',
                'price' => 700,
                'unified_code' => 'Helal3Giga4G_PRE',
                'fueture' => '3 جيجا',

            ],
            [

                'name' => 'باقة هلال 2جيجا فورجي',
                'price' => 500,
                'unified_code' => 'Helal2Giga4G_PRE',
                'fueture' => '2 جيجا',

            ],
            [

                'name' => 'باقة هلال 1جيجا فورجي',
                'price' => 300,

                'unified_code' => 'Helal1Giga4G_PRE',
                'fueture' => '1 جيجا',

            ],
            [

                'name' => 'باقه السعر الموحد 4 جيجا فورجي',
                'price' => 2904,
                'unified_code' => 'Mix_4GB_4G_PRE',
                'fueture' => ' 2 جيجا +2جيجا من 2 حتي 12
                  +200_sms
                 +300_call '
            ],

            [
                'name' => 'باقة السعر الموحد مكس 5000',
                'price' => 4901,

                'unified_code' => 'Mix_5000_PRE',
                'fueture' => '+800 sma +1000شبكة +200 يو 700ميجا',

            ],
            [

                'name' => 'باقة السعر الموحد مكس 10000',
                'price' => 9862,
                'unified_code' => 'Mix_10000_PRE',
                'fueture' => ' +1000 sms+2000شبكة +450يو 1000 ميجا',

            ],
            [

                'name' => 'باقة السعر الموحد فورجي ماكس 5جيجا',
                'price' => 5445,
                'unified_code' => 'Mix_5Giga_4G_PRE',
                'fueture' => ' net +100 Sms +500شبكة +100يو 5 جيجا',

            ],
            [

                'name' => 'باقة السعر الموحد فورجي ماكس 12جيجا',
                'price' => 9874,
                'unified_code' => 'Mix_12Giga_4G_PRE',
                'fueture' => ' +200sms + 500شبكله +100يو 12 جيجا',

            ],
            [

                'name' => 'مكس 6 جيجا فورجي (30 يوم)',
                'price' => 3412,
                'unified_code' => 'Mix_6GB_4G_PRE',
                'fueture' => '6 جيجا
                +sms 120 رسالة
                call 120 دقيقة',
            ],
            [

                'name' => 'مكس 1.5 جيجا فورجي( 72 ساعة )',
                'price' => 962,
                'unified_code' => 'Mix_1.5GB_4G_PRE',
                'fueture' => '1.5 جيجا
                sms 90 رسالة
                call 90 دقيقة',
            ],
            [

                'name' => 'سمارت 8 جيجا فورجي( 30 يوم)',
                'price' => 3485,
                'unified_code' => 'mada_8GB_4G_PRE',
                'fueture' => '8 جيجا',

            ],
            [

                'name' => 'سمارت 5 جيجا فورجي (14 يوم)',
                'price' => 2420,
                'unified_code' => 'mada_5GB_4G_PRE',
                'fueture' => '5 جيجا',

            ],
            [

                'name' => 'سمارت  1 جيجا فورجي (48 ساعة)',
                'price' => 484,
                'unified_code' => 'mada_1GB_4G_PRE',
                'fueture' => '1 جيجا',

            ],
            [

                'name' => 'سمارت 0.5 جيجا فورجي (24 ساعة )',
                'price' => 266,
                'unified_code' => 'mada_0.5GB_4G_PRE',
                'fueture' => '0.5 جيجا',

            ],

            [

                'name' => 'مكس الاسبوعية',
                'price' => 496,
                'unified_code' => 'PREWeeklyMix',
                'fueture' => '100 ميجا
                sms 50 رسالة
                call 75 دقيقة',
            ],
            [

                'name' => 'واتساب بلاحدود',
                'price' => 484,
                'unified_code' => 'PREWhatsApp',
                'fueture' => 'واتساب بلاحدود',

            ],
            [

                'name' => 'دفع مسبق - 188 ميجابايت',
                'price' => 1210,
                'unified_code' => 'PRESN188MB',
                'fueture' => '188 ميجابايت',

            ],
            [

                'name' => 'مكس (600 دقيقة - 700 رسالة - 300 ميجا ) دفع مسبق',
                'price' => 2420,

                'unified_code' => 'PREMIX600',
                'fueture' => '300 ميجا+300
                sms 600 رسالة
                call 600 دقيقة',
            ],
            [

                'name' => 'مكس (300دقيقة 400 رسالة 100 ميجا ) دفع مسبق',
                'price' => 1250,

                'unified_code' => 'PREMIX300',
                'fueture' => '100 ميجا+200
                sms 300 رسالة
                call 300دقيقة',
            ],
            [

                'name' => 'سوا250 دقيقة300 رسالة الشهرية',
                'price' => 1815,
                'unified_code' => 'Sawa_250_PRE',
                'fueture' =>
                ' sms 300 رسالة
                call 250'
            ],
            [

                'name' => 'فوترة 500 ميجا',
                'price' => 1210,
                'unified_code' => 'POSSN250MB',
                'fueture' => '500 ميجا',

            ],
            [

                'name' => 'باقة 2 جيجاالأسبوعية',
                'price' => 1210,
                'unified_code' => 'WeeklyPRE2GB',
                'fueture' => '2 جيجا',

            ],
            [

                'name' => 'مكالمات 600 دقيقة الأسبوعية',
                'price' => 1004,
                'unified_code' => 'WeeklyPRE600Min',
                'fueture' => '600 دقيقه',

            ],
            [

                'name' => 'باقة رسايل 750 رسالة',
                'price' => 1210,
                'unified_code' => 'PRE_750_SMS',
                'fueture' => '750 رسالة',

            ],
            [

                'name' => 'توفير اليومية',
                'price' => 12,
                'unified_code' => 'PRETawfeer',
                'fueture' => '50 ميجا
                 sms20 رسالة
                 call 150 دقيقة',
            ],
            [

                'name' => 'مكالمات 400 دقيقة',
                'price' => 1210,
                'unified_code' => 'PRE400Min',
                'fueture' => '400 دقيقة',
            ],
            [

                'name' => 'مكس بلس',
                'price' => 1513,

                'unified_code' => 'PREMIXPLUS',
                'fueture' => '200ميجا
                sms-200
                call 200 دقيقه',
            ],
        ];
        DB::table('you_offers')->insert($data);
    }
}
