<?php

namespace App\Http\Controllers\Trips;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Trips\Citys;
use App\Models\Trips\TripPrice;

class cityController extends Controller
{

    public function index()
    {
        $cities = Citys::where('is_active', true)
            ->orderBy('name')
            ->get();
        return response()->json(['cities' => $cities]);
    }

    public function getTripPrices(Request $request)
    {
        $request->validate([
            'departure_city_id' => 'required|exists:cities,id',
            'destination_city_id' => 'required|exists:cities,id',
        ]);

        $tripPrices = TripPrice::where('departure_city_id', $request->departure_city_id)
            ->where('destination_city_id', $request->destination_city_id)
            ->where('is_active', true)
            ->with(['departureCity', 'destinationCity'])
            ->get();

        return response()->json(['trip_prices' => $tripPrices]);
    }
}
