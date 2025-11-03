<?php

namespace App\Traits\Journal;
use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Model;
use App\Models\LineItem;

trait UpdateLineItemTrait
{
    //
    use ViewLineItemTrait;

    protected function handleRecordUpdate($record, array $data): Model
    {
        // Manually handle updating the related Customer
        //dd($data);
        $lineItem= LineItem::where('id', $data['lineItems']['id'])->first();

        if ($lineItem) {
            $lineItem->update([
                'amount' => $data['lineItems']['amount'],
                'account_id' => $data['lineItems']['account_id'],
            ]);
        } else {
            $lineItem = $record->lineItems()->create($data['lineItems']);
        }

     

        // Update the main Order model
        $record->update($data);
        return $record;
    }
}
