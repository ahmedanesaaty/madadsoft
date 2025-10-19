<?php

namespace App\Filament\App\Actions;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OffersTableSeeder extends Seeder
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
            ['offerId' => 'A64329', 'offer_price' => '479',
            'offer_typ' => '0','offer_line' => '0',
            'offer_nameAr' => 'مزايا الأسبوعية','offer_nameEn' => 'مزايا الأسبوعيه'
            ],

            ['offerId' => 'A38394', 'offer_price' => '1196',
            'offer_typ' => 'دفع مسبق','offer_line' => 'شريحة+برمجة',
            'offer_nameAr' => 'مزايا الشهريه-دفع مسبق',
            'offer_nameEn' => ' Mazaya_Prepaid'
            ],
            ['offerId' => 'A75328', 'offer_price' => '2000',
            'offer_typ' => 'دفع مسبق','offer_line' => 'شريحة+برمجة',
            'offer_nameAr' => 'مزايا ماكس الشرية','offer_nameEn' => 'Mazaya_Max'
            ],

                 ];

        DB::table('offers')->insert($data);
    }
    }

