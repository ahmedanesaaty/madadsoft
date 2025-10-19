<?php

namespace App\Http\Controllers\Trips;

use App\Http\Controllers\Controller;
use App\Models\Trips\Hotel;
use App\Models\Trips\Room;
use App\Models\Trips\Trip;
// use App\Models\Trip;
// use App\Models\Hotel;
// use App\Models\Room;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function searchTrips(Request $request)
    {
        $query = Trip::query()
            ->with(['company'])
            ->where('available_seats', '>', 0);

        if ($request->departure) {
            $query->where('departure_location', 'like', "%{$request->departure}%");
        }

        if ($request->destination) {
            $query->where('destination_location', 'like', "%{$request->destination}%");
        }

        if ($request->transportation_type) {
            $query->where('transportation_type', $request->transportation_type);
        }

        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->date) {
            $query->whereDate('departure_time', $request->date);
        }

        return response()->json([
            'trips' => $query->paginate($request->per_page ?? 15)
        ]);
    }

    public function searchHotels(Request $request)
    {
        $query = Hotel::query()
            ->with(['rooms'])
            ->withAvg('reviews', 'rating');

        if ($request->city) {
            $query->where('city', 'like', "%{$request->city}%");
        }

        if ($request->country) {
            $query->where('country', 'like', "%{$request->country}%");
        }

        if ($request->min_price) {
            $query->whereHas('rooms', function ($q) use ($request) {
                $q->where('price_per_night', '>=', $request->min_price);
            });
        }

        if ($request->max_price) {
            $query->whereHas('rooms', function ($q) use ($request) {
                $q->where('price_per_night', '<=', $request->max_price);
            });
        }

        return response()->json([
            'hotels' => $query->paginate($request->per_page ?? 15)
        ]);
    }

    public function searchRooms(Request $request)
    {
        $query = Room::query()
            ->with(['hotel'])
            ->where('hotel_id', $request->hotel_id);

        if ($request->room_type) {
            $query->where('room_type', $request->room_type);
        }

        if ($request->min_price) {
            $query->where('price_per_night', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price_per_night', '<=', $request->max_price);
        }

        if ($request->capacity) {
            $query->where('capacity', '>=', $request->capacity);
        }

        return response()->json([
            'rooms' => $query->paginate($request->per_page ?? 15)
        ]);
    }
}
