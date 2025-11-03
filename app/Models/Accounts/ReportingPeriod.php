<?php

namespace App\Models\Accounts;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use IFRS\Models\ReportingPeriod as IfReportingPeriod;
use Illuminate\Support\Facades\Auth;
use App\Traits\CompanySegregatingTrait;
use App\Traits\Owner\OwnerIdTrait;
use App\Traits\EntityScopeTrait;
use IFRS\Exceptions\MissingReportingPeriod;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReportingPeriod extends IfReportingPeriod
{

    // use CompanySegregatingTrait;
    // use OwnerIdTrait;
    // public static function booted():void{
    //     dd(  self::query()->toSql());
    // }كلما كان الشخص غريباً كلما أحترموة وقدروة تريدأن
    // يهابك الجميع كن محهولاً وألتزم الصمت
    use EntityScopeTrait;
    protected $fillable = [
        'period_count',
        'calendar_year',
        'status',
        'entity_id',
        'company_id',
    ];

    public static function getPeriod($date = null,  $entity = null)
    {
        if (is_null($entity)) {
            $entity = Auth::user()->entity();
        }

        $year = ReportingPeriod::year($date, $entity);

        $period = ReportingPeriod::where("calendar_year", $year)
            ->where('entity_id', '=', $entity->id)->first();
        if (is_null($period)) {
            throw new MissingReportingPeriod($entity->name, $year);
        }
        return $period;
    }

    public static function year($date = null,  $entity = null)
    {
        if (is_null($entity)) {
            $entity = Auth::user()->entity();
        }

        if (is_null($entity)) {
            return date("Y");
        }

        $year = is_null($date) ? date("Y") : date("Y", strtotime($date));
        $month = is_null($date) ? date("m") : date("m", strtotime($date));

        Log::info('user id account ID:' . $entity->year_start);
        $year = intval($month) < $entity->year_start ? intval($year) - 1 : $year;

        return intval($year);
    }

    public static function periodEnd($date = null,  $entity = null)
    {
        return ReportingPeriod::periodStart($date, $entity)
            ->addYear()
            ->subDay();
    }

    /**
     * ReportingPeriod start date
     *
     * @return Carbon $date
     */
    public static function periodStart($date = null,  $entity = null)
    {
        if (is_null($entity)) {
            if (Auth::user()) {
                $entity = Auth::user()->entity();
            }
        }
        return is_null($entity) ? Carbon::parse(date("Y") . "-01-01")->startOfDay() : Carbon::create(
            ReportingPeriod::year($date, $entity),
            $entity->year_start,
            1
        )->startOfDay();
    }
}
