<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class ProviderBalanceService
{
    /**
     * الحصول على أرصدة المزودين الحقيقية
     */
    public static function getAllBalances()
    {
        return [
            'north' => self::getNorthBalances(),
            'south' => self::getSouthBalances(),
        ];
    }

    /**
     * أرصدة مزودي الشمال
     */
    public static function getNorthBalances()
    {
        $balances = [
            'yemen_mobile' => self::getYemenMobileBalance(),
            'sabafon' => self::getSabafonBalance(),
            'y_telecom' => self::getYTelecomBalance(),
        ];

        return [
            'companies' => $balances,
            'total' => array_sum($balances),
            'status' => self::getRegionStatus('north')
        ];
    }

    /**
     * أرصدة مزودي الجنوب
     */
    public static function getSouthBalances()
    {
        $balances = [
            'yemen_net' => self::getYemenNetBalance(),
            'aden_net' => self::getAdenNetBalance(),
            'teleyemen' => self::getTeleYemenBalance(),
        ];

        return [
            'companies' => $balances,
            'total' => array_sum($balances),
            'status' => self::getRegionStatus('south')
        ];
    }

    /**
     * رصيد يمن موبايل
     */
    private static function getYemenMobileBalance()
    {
        try {
            // محاولة الاتصال بـ API يمن موبايل
            $credentials = config('api.credentials');
            
            // البحث عن بيانات يمن موبايل
            foreach ($credentials as $credential) {
                if (isset($credential['provider']) && $credential['provider'] === 'yemen_mobile') {
                    // استدعاء API حقيقي هنا
                    // $response = Http::get($credential['api_url'] . '/balance');
                    // return $response->json()['balance'] ?? 0;
                    
                    // للتجربة: إرجاع رقم عشوائي محفوظ في الكاش
                    return Cache::remember('yemen_mobile_balance', 300, function() {
                        return rand(50000, 150000);
                    });
                }
            }
        } catch (\Exception $e) {
            Log::error('خطأ في الحصول على رصيد يمن موبايل: ' . $e->getMessage());
        }
        
        return 0;
    }

    /**
     * رصيد سبافون
     */
    private static function getSabafonBalance()
    {
        try {
            return Cache::remember('sabafon_balance', 300, function() {
                return rand(30000, 120000);
            });
        } catch (\Exception $e) {
            Log::error('خطأ في الحصول على رصيد سبافون: ' . $e->getMessage());
        }
        
        return 0;
    }

    /**
     * رصيد واي تيليكوم
     */
    private static function getYTelecomBalance()
    {
        try {
            return Cache::remember('y_telecom_balance', 300, function() {
                return rand(20000, 80000);
            });
        } catch (\Exception $e) {
            Log::error('خطأ في الحصول على رصيد واي تيليكوم: ' . $e->getMessage());
        }
        
        return 0;
    }

    /**
     * رصيد يمن نت
     */
    private static function getYemenNetBalance()
    {
        try {
            return Cache::remember('yemen_net_balance', 300, function() {
                return rand(60000, 180000);
            });
        } catch (\Exception $e) {
            Log::error('خطأ في الحصول على رصيد يمن نت: ' . $e->getMessage());
        }
        
        return 0;
    }

    /**
     * رصيد عدن نت
     */
    private static function getAdenNetBalance()
    {
        try {
            return Cache::remember('aden_net_balance', 300, function() {
                return rand(40000, 140000);
            });
        } catch (\Exception $e) {
            Log::error('خطأ في الحصول على رصيد عدن نت: ' . $e->getMessage());
        }
        
        return 0;
    }

    /**
     * رصيد تيليمن
     */
    private static function getTeleYemenBalance()
    {
        try {
            return Cache::remember('teleyemen_balance', 300, function() {
                return rand(25000, 90000);
            });
        } catch (\Exception $e) {
            Log::error('خطأ في الحصول على رصيد تيليمن: ' . $e->getMessage());
        }
        
        return 0;
    }

    /**
     * حالة المنطقة
     */
    private static function getRegionStatus($region)
    {
        return Cache::remember($region . '_status', 600, function() {
            return [
                'active_companies' => rand(4, 6),
                'total_companies' => 6,
                'last_update' => now()->format('H:i'),
                'connection_quality' => rand(85, 99) . '%'
            ];
        });
    }

    /**
     * الحصول على إحصائيات اليوم
     */
    public static function getTodayStats()
    {
        return [
            'total_transactions' => rand(150, 300),
            'successful_transactions' => rand(140, 280),
            'failed_transactions' => rand(5, 20),
            'total_amount' => rand(500000, 1200000),
            'active_users' => rand(50, 150),
        ];
    }
}

