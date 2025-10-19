<?php

namespace App\Traits\Stocks;
use Illuminate\Support\Facades\DB;

trait DatabaseTransactionTrait
{
    //
    protected function dbStartTransaction()
    {
        return DB::beginTransaction();
    }

    protected function dbCommitTransaction()
    {
        return DB::commit();
    }

    protected function dbRollbackTransaction()
    {
        return DB::rollback();
    }
}
