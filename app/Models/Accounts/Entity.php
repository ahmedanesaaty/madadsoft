<?php

/**
 * Eloquent IFRS Accounting
 *
 * @author    Edward Mungai
 * @copyright Edward Mungai, 2020, Germany
 * @license   MIT
 */

namespace App\Models\Accounts;


use App\Models\clinics\BookingUser;
use App\Models\clinics\Clinic;
use App\Models\halls\BookingCondition;
use App\Models\halls\BookingPrice;
use App\Models\halls\EventType;
use App\Models\halls\Hall;
use App\Models\halls\HallBooking;
use App\Models\halls\Insurance;
use App\Models\Items\Item;
use App\Models\Mesages\SendMasseg;
use App\Models\Stocks\AdjustmentStock;
use App\Models\Stocks\Stock;
use Carbon\Carbon;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use IFRS\Exceptions\MissingReportingCurrency;
use IFRS\Exceptions\UnconfiguredLocale;

use IFRS\Interfaces\Recyclable;

use IFRS\Traits\Recycling;
use IFRS\Traits\ModelTablePrefix;


use App\Models\DeviceLicense;

use Filament\Models\Contracts\HasAvatar;
use Laravel\Jetstream\Events\TeamCreated;
use Laravel\Jetstream\Events\TeamDeleted;
use Laravel\Jetstream\Events\TeamUpdated;
use Laravel\Jetstream\Team as JetstreamTeam;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


use App\Models\Account as OwnerAccount;
use App\Models\recharge\Credential;
use App\Models\recharge\OffersModel;
use App\Models\recharge\SabaphoneModel;
use App\Models\recharge\WhyOffers;
use App\Models\recharge\YemenNetOffers;
use App\Models\recharge\YM_bill_ballance_table;
use App\Models\recharge\YMCatogray;
use App\Models\recharge\YouOffers;
use App\Models\Role;
use App\Models\Trips\Citys;
use App\Models\Trips\newTrip;
use App\Models\SmsMessage; // تأكد من المسار الصحيح

use App\Models\Trips\TripBooking;
use App\Models\Trips\TripPrice;
use App\Models\wallet\Customer_mlti_wallet;
use App\Models\wallet\CustomerWallet;
use App\Models\wallet\Wallet_transaction;
use App\Models\ModuleRequest;
use App\Enums\SystemModule;
use App\Traits\Stocks\TenantRelationTrait;
use App\Traits\Whatsapp\TenantRelationTrait as WhatsTenantRelation;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\TblTargat;
use App\Models\CurrencyRate;
use App\Models\Provider;
use App\Traits\AssignCompanyReportingCurrencyTrait;

/**
 * Class Entity
 *
 * @package Ekmungai\Eloquent-IFRS
 *
 * @property Currency $currency
 * @property string $name
 * @property bool $multi_currency
 * @property integer $year_start
 * @property Carbon $destroyed_at
 * @property Carbon $deleted_at
 */
class Entity  extends JetstreamTeam implements HasAvatar, HasMedia,  Recyclable
{
    use SoftDeletes;
    use Recycling;
    use ModelTablePrefix;
    use InteractsWithMedia;
    use AssignCompanyReportingCurrencyTrait;
    use TenantRelationTrait;
    use WhatsTenantRelation;

    /**
     * مفاتيح الهوية (مهم لـ SQL Server حتى لا يعتبر id Dirty)
     */
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
protected $fillable = [
    'name',
    'currency_id',
    'parent_id',
    'year_start',
    'multi_currency',
    'locale',
    'provider_id', // ✅ الكيان الآن يقبل تعيين المزود
        'logo',

];


public function provider(): BelongsTo
{
    return $this->belongsTo(Provider::class, 'provider_id');
}

public function tblAccounts()
{
    return $this->hasMany(\App\Models\TblAccount::class, 'entity_id');
}


    public function smsMessages()
{
    return $this->hasMany(SmsMessage::class, 'entity_id', 'id');
}

    public function deviceLicenses()
    {
        return $this->hasMany(DeviceLicense::class, 'entity_id');
    }

public function tblCurrencySms(): HasMany
{
    return $this->hasMany(\App\Models\TblCurrencySms::class, 'entity_id');
}
    public function tblTargatSms(): HasMany
    {
        return $this->hasMany(\App\Models\TblTargatSms::class, 'entity_id');
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->getFirstMediaUrl('avatar') ?: null;
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(OwnerAccount::class, 'account_id');
    }
    protected $dispatchesEvents = [
        'created' => TeamCreated::class,
        'updated' => TeamUpdated::class,
        'deleted' => TeamDeleted::class,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'personal_team' => 'boolean',
            // منع اختلاف النوع بين "1" و 1 الذي قد يجعل id يظهر Dirty
            'id' => 'integer',
            'account_id' => 'integer',
            'currency_id' => 'integer',
            'parent_id' => 'integer',
        ];
    }
    /**
     * Entity's Reporting Currency.
     *
     * @return \Illuminate\Database\Eloquent\Relations\belongsTo
     */
    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function tblTargats(): HasMany
    {
        return $this->hasMany(TblTargat::class, 'entity_id', 'id');
    }

       public function currencyRates(): HasMany
    {
        return $this->hasMany(CurrencyRate::class, 'entity_id');
    }

    /**
     * Instance Identifier.
     *
     * @return string
     */
    public function toString($type = false)
    {
        $classname = explode('\\', self::class);
        return $type ? array_pop($classname) . ': ' . $this->name : $this->name;
    }

    /**
     * Model's Parent Entity (if exists).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function parent()
    {
        return $this->belongsTo(Entity::class);
    }

    /**
     * Model's Daughter Entities (if any).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function daughters()
    {
        return $this->hasMany(Entity::class, 'parent_id', 'id');
    }

    /**
     * Users associated with the reporting Entity.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users()
    {
        return $this->hasMany(config('ifrs.user_model'));
    }

    /**
     * Entity's Registered Currencies.
     *
     * @return \Illuminate\Database\Eloquent\Relations\hasMany
     */
    public function currencies()
    {
        return $this->hasMany(Currency::class);
    }
    public function categories()
    {
        return $this->hasMany(Category::class);
    }
    public function accounts()
    {
        return $this->hasMany(Account::class);
    }
    public function exchangeRates()
    {
        return $this->hasMany(ExchangeRate::class);
    }
    public function cashSales()
    {
        return $this->hasMany(CashSale::class);
    }
    public function simpleEntries()
    {
        return $this->hasMany(SimpleEntry::class);
    }
    public function cashPurchases()
    {
        return $this->hasMany(CashPurchase::class);
    }
    public function journalEntries()
    {
        return $this->hasMany(JournalEntry::class);
    }

    public function roles()
    {
        return $this->hasMany(Role::class);
    }
    public function bookingUsers()
    {
        return $this->hasMany(BookingUser::class, 'entity_id', 'id');
    }

    public function clinics()
    {
        return $this->hasMany(Clinic::class, 'entity_id', 'id');
    }

    public function clinicBooking()
    {
        return $this->hasMany(BookingUser::class, 'entity_id', 'id');
    }

    public function user_Credential()
    {
        return $this->hasMany(Credential::class, 'entity_id', 'id');
    }

    public function bookingConditions()
    {
        return $this->hasMany(BookingCondition::class, 'entity_id', 'id');
    }

    public function items()
    {
        return $this->hasMany(Item::class, 'entity_id', 'id');
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class, 'stock_id', 'id');
    }

    public function bookingPrices()
    {
        return $this->hasMany(BookingPrice::class, 'entity_id', 'id');
    }

    public function eventTypes()
    {
        return $this->hasMany(EventType::class, 'entity_id', 'id');
    }

    public function halls()
    {
        return $this->hasMany(Hall::class, 'entity_id', 'id');
    }
    //Recharge and Bill ballance relations

    public function Op_YM_bill_ballances()
    {
        return $this->hasMany(YM_bill_ballance_table::class, 'entity_id', 'id');
    }

    public function YMobiles()
    {
        return $this->hasMany(OffersModel::class, 'entity_id', 'id');
    }

    public function Yous()
    {
        return $this->hasMany(YouOffers::class, 'entity_id', 'id');
    }

    
       public function whatsTransferErrors(): HasMany
    {
        return $this->hasMany(\App\Models\Whatsapp\WhatsTransferError::class, 'entity_id');
    }

 
    public function currencyCommissions()
{
    return $this->hasMany(\App\Models\CurrencyCommission::class, 'entity_id');
}


    public function spaphones()
    {
        return $this->hasMany(SabaphoneModel::class, 'entity_id', 'id');
    }

    public function whys()
    {
        return $this->hasMany(WhyOffers::class, 'entity_id', 'id');
    }

    public function YMobile_Catograys()
    {
        return $this->hasMany(YMCatogray::class, 'entity_id', 'id');
    }

    public function YemenNetOffers()
    {
        return $this->hasMany(YemenNetOffers::class, 'entity_id', 'id');
    }
    // Trips
    public function newTrips()
    {
        return $this->hasMany(newTrip::class, 'entity_id');
    }

    public function Tripbookings()
    {
        return $this->hasMany(TripBooking::class, 'entity_id', 'id');
    }

    public function trip_prices()
    {
        return $this->hasMany(TripPrice::class, 'entity_id', 'id');
    }

    public function Citys()
    {
        return $this->hasMany(Citys::class, 'entity_id');
    }
    // wallets
    public function customerMltiWallets ()
    {
        return $this->hasMany(Customer_mlti_wallet::class, 'entity_id', 'id');
    }

    public function customerWallets ()
    {
        return $this->hasMany(CustomerWallet::class, 'entity_id', 'id');
    }

    public function wallet_transactions ()
    {
        return $this->hasMany(Wallet_transaction::class, 'entity_id', 'id');
    }

    public function hallBookings()
    {
        return $this->hasMany(HallBooking::class, 'entity_id', 'id');
    }

    public function insurances()
    {
        return $this->hasMany(Insurance::class, 'entity_id', 'id');
    }

    public function adjustmentStocks()
    {
        return $this->hasMany(AdjustmentStock::class, 'entity_id', 'id');
    }

    // Module Licensing Relations
    public function moduleRequests()
    {
        return $this->hasMany(ModuleRequest::class, 'entity_id', 'id');
    }

    public function approvedModules()
    {
        return $this->moduleRequests()->approved();
    }

    public function activeModules()
    {
        return $this->moduleRequests()->active();
    }

    public function pendingModules()
    {
        return $this->moduleRequests()->pending();
    }

    // Employee Relations
    public function employees()
    {
        return $this->hasMany(\App\Models\Employee::class, 'entity_id', 'id');
    }

    public function employeeRoles()
    {
        return $this->hasMany(\App\Models\EmployeeRole::class, 'entity_id', 'id');
    }

    public function activeEmployees()
    {
        return $this->employees()->active();
    }

    /**
     * Check if entity has access to a specific module
     */
    public function hasModuleAccess(SystemModule $module): bool
    {
        return $this->activeModules()
            ->where('module', $module->value)
            ->exists();
    }

    /**
     * Get all active module names for this entity
     */
    public function getActiveModulesAttribute(): array
    {
        return $this->activeModules()
            ->pluck('module')
            ->toArray();
    }


    /**
     * Entity's Reporting Periods.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reportingPeriods()
    {
        return $this->hasMany(ReportingPeriod::class);
    }

    /**
     * Entity attributes
     *
     * @return object
     */
    public function attributes()
    {
        return (object)$this->attributes;
    }

    /**
     * Reporting Currency Default Rate.
     *
     * @return ExchangeRate
     */
    public function getDefaultRateAttribute(): ExchangeRate
    {

        $now = Carbon::now();
        $existing = ExchangeRate::where([
            "entity_id" => $this->id,
            "currency_id" => $this->currency_id,
        ])->where("valid_from", "<=", $now)
            ->first();

        if (!is_null($existing)) {
            return $existing;
        }

        $new = new ExchangeRate([
            'valid_from' => $now,
            'currency_id' => $this->reportingCurrency->id,
            "rate" => 1,
            'entity_id' => $this->id
        ]);

        $new->save();

        return $new;
    }

    /**
     * Current Reporting Period for the Entity.
     *
     * @return ReportingPeriod
     */
    public function getCurrentReportingPeriodAttribute(): ReportingPeriod
    {
        $existing = $this->reportingPeriods->where('calendar_year', date("Y"))
            ->where('entity_id', '=', $this->id)->first();

        if (!is_null($existing)) {
            return $existing;
        }

        $new = new ReportingPeriod([
            'calendar_year' => date('Y'),
            'period_count' => count(ReportingPeriod::where('entity_id', '=', $this->id)->withTrashed()->get()) + 1,
            'entity_id' => $this->id
        ]);

        $new->save();

        return $new;
    }

    /**
     * Reporting Currency for the Entity.
     *
     * @return Currency
     */
    public function getReportingCurrencyAttribute(): Currency
    {
        if (is_null($this->currency) && is_null($this->parent)) {
            throw new MissingReportingCurrency($this->name);
        }

        return is_null($this->parent) ? $this->currency : $this->parent->currency;
    }

    /**
     * Format the given amount and currency according to the given locale.
     *
     * @param float $amount
     * @param string $currencyCode
     * @param string $locale
     * @return string
     */
    public function localizeAmount(float $amount, string $currencyCode = null, $locale = null)
    {
        if (is_null($locale)) {
            $locale = $this->locale;
        }
        if (is_null($currencyCode)) {
            $currencyCode = $this->reportingCurrency->currency_code;
        }

        $format = \NumberFormatter::create($locale, \NumberFormatter::CURRENCY);
        return $format->formatCurrency($amount, $currencyCode);
    }

    /**
     * Validate Entity.
     */
    public function save(array $options = []): bool
    {
        if (is_null($this->locale)) {
            $this->locale = config('ifrs.locales')[0];
        } else {
            if (!in_array($this->locale, config('ifrs.locales'))) {
                throw new UnconfiguredLocale($this->locale);
            }
        }

        // التحقق من عدم تكرار اسم الكيان
        if ($this->name) {
            $existingEntity = static::where('name', $this->name)
                ->where('id', '!=', $this->id ?? 0)
                ->first();
                
            if ($existingEntity) {
                throw new \Exception('اسم الكيان موجود مسبقاً. يرجى اختيار اسم آخر.');
            }
        }

        /**
         * مهم لـ SQL Server:
         * - منع تحديث عمود الهوية IDENTITY (id)
         * - وعدم جعل created_at يظهر كحقل Dirty أثناء التحديث
         */
        if ($this->exists) {
            $this->syncOriginalAttribute('id');
            $this->syncOriginalAttribute($this->getCreatedAtColumn());
        }

        return parent::save($options);
    }
}
