<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Whatsapp\WhatsTransfer;
use App\Http\Resources\TransferResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class WhatsTransferController extends Controller
{
    //
    public function index($lastId=1)
    {
      //  Log::info("authUserID:".Auth::user());
      //  return response()->json(["message"=>Auth::user()->id]);


        $transfers =WhatsTransfer::where('entity_id',Auth::user()->entity->id)
        ->where('id', '>',$lastId )->get();
     //   Log::info("authUserID:".$transfers);
        return response()->json(['transfers' => TransferResource::collection($transfers)], 200);
    }


    // public function store(Request $request)
    // {
    //     // Validate the request data
    //     $request->validate([
    //         'status' => 'string',
    //         'amount'=> 'numeric',
    //         'rec_name'=> 'string',
    //         'rec_mobile'=> 'string',
    //         'sender_name'=> 'string',
    //         'target'=> 'string',
    //         'currency'=> 'string',
    //         'city'=> 'string',
    //         'note'=> 'string',

    //         // Add other fields as needed
    //     ]);

    //     $transfer = WhatsTransfer::create($request->all());
    //     return response()->json(['message' => 'WhatsTransfer created successfully'], 201);
    //     //return response()->json([ 'data' => json_encode($request)], 200);
    // }


    /**
     * Display the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request )
    {

        // Validate the request data
        $request->validate([
            'status' => 'string',
            'id' => 'required|integer|exists:whats_transfers,id',
            'amount'=> 'numeric',
            'rec_name'=> 'string',
            'rec_mobile'=> 'string',
            'sender_name'=> 'string',
            'target'=> 'string',
            'currency'=> 'string',
            'city'=> 'string',
            'note'=> 'string',
            // Add other fields as needed
        ]);

        $WhatsTransfer = WhatsTransfer::find($request->id);

        if (!$WhatsTransfer) {
            return response()->json(['message' => 'WhatsTransfer not found'], 404);
        }
        $WhatsTransfer->update($request->all());
        return response()->json(['message' => 'WhatsTransfer updated successfully'], 200);
        //return response()->json([ 'data' => json_encode($request)], 200);
    }
}
