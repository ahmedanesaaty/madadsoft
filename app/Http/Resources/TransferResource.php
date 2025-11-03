<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;

class TransferResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    // public function toArray(Request $request): array
    // {
    //     return parent::toArray($request);

    // }
    public function toArray(Request $request): array
    {
            //  Log::info("whats transfer:",$this->toArray(),$this->customer->toArray());
            //  Log::info('Underlying Model Data:', $this->resource->toArray(),);
        return [
            'id' => $this->id,
            'amount' => (float)$this->amount,
            'receiver_name' => $this->rec_name??'',
            'receiver_mobile' => $this->rec_mobile??'',
            'sender_name' => $this->sender_name??"",
            'account_name'=>$this->customer->name??$this->customer->name_teller_account??'',
            'sender_mobile' => $this->customer->mobile??'',
            'target' => $this->target??$this->customer->target??'',
            'currency' => $this->currency??$this->customer->currency??'',
            'city' => $this->city??"",
            'note' =>$this->note??'',
            'orginal_msg' => $this->org_msg??'',
            'TransferState' => $this->status,
            // 'created_at' => $this->created_at,
            // 'updated_at' => $this->updated_at,
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updated_at ? $this->updated_at->format('Y-m-d H:i:s') : null,

            // $comm=Auth::user()->entity->get_commission($get('amount'),$get('currency_id'));
        ];

    }
}
