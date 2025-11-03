<?php

namespace App\Traits\Stocks;

trait VerifyTrait
{
    //
    public function isValidQuantity($quantity)
    {
        if ($this->isPositive($quantity)) {
            return true;
        }

        // $message = Lang::get('inventory::exceptions.InvalidQuantityException', [
        //     'quantity' => $quantity,
        // ]);

        // throw new InvalidQuantityException($message);
    }
    private function isPositive($number)
    {
        if (is_numeric($number)) {
            return ($number >= 0 ? true : false);
        }

        return false;
    }

}
