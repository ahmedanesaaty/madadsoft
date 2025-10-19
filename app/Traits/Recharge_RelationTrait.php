<?php

namespace App\Traits;

use App\Models\recharge\OffersModel;
use App\Models\recharge\SabaphoneModel;
use App\Models\recharge\WhyOffers;
use App\Models\recharge\YM_bill_ballance_table;
use App\Models\recharge\YMCatogray;
use App\Models\recharge\YouOffers;

trait Recharge_RelationTrait
{
    public function YMOffersModel ()
    {
        return $this->hasMany(OffersModel::class);
    }

    public function SphOffers ()
    {
        return $this->hasMany(SabaphoneModel::class);
    }
    public function YouOffers ()
    {
        return $this->hasMany(YouOffers::class);
    }
    public function WhyOffersModel ()
    {
        return $this->hasMany(WhyOffers::class);
    }
    public function YMCatogray ()
    {
        return $this->hasMany(YMCatogray::class);
    }
    public function Operation_records ()
    {
        return $this->hasMany(YM_bill_ballance_table::class);
    }

}
