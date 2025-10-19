<?php

namespace App\Traits\Journal;

trait ViewLineItemTrait
{
    //
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $lineItems = $this->record->lineItems;
        $lineItem=$lineItems[0];
        $data["lineItems"]['id'] = $lineItem->id;
        $data["lineItems"]['amount'] = $lineItem->amount;
        $data["lineItems"]['account_id'] = $lineItem->account_id;
        return $data;
    }
}
