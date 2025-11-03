<?php

namespace App\Http\Controllers\Trips;

use App\Http\Controllers\Controller;
use App\Models\Trips\Company;
use App\Models\Trips\Hotel;
use App\Models\Trips\Offer;
// use App\Models\Offer;
// use App\Models\Hotel;
// use App\Models\Company;
use Illuminate\Http\Request;

// class OfferController extends Controller
// {
//     public function index(Request $request)
//     {
//         $query = Offer::query()
//             ->with('offerable')
//             ->where('is_active', true)
//             ->where('valid_until', '>', now());

//         if ($request->type) {
//             $offerableType = $request->type === 'hotel' ? Hotel::class : Company::class;
//             $query->where('offerable_type', $offerableType);
//         }

//         return response()->json([
//             'offers' => $query->latest()->paginate(15)
//         ]);
//     }

//     public function store(Request $request)
//     {
//         $request->validate([
//             'offerable_type' => 'required|in:hotel,company',
//             'offerable_id' => 'required|integer',
//             'title' => 'required|string',
//             'description' => 'required|string',
//             'discount_percentage' => 'required_without:discount_amount|nullable|numeric|min:0|max:100',
//             'discount_amount' => 'required_without:discount_percentage|nullable|numeric|min:0',
//             'valid_from' => 'required|date',
//             'valid_until' => 'required|date|after:valid_from',
//         ]);

//         $offerableType = $request->offerable_type === 'hotel' ? Hotel::class : Company::class;
//         $offerable = $offerableType::findOrFail($request->offerable_id);

//         // Check if user has permission to create offer
//         if ($offerable->user_id !== auth()->id()) {
//             return response()->json(['message' => 'Unauthorized'], 403);
//         }

//         $offer = Offer::create([
//             'offerable_type' => $offerableType,
//             'offerable_id' => $offerable->id,
//             'title' => $request->title,
//             'description' => $request->description,
//             'discount_percentage' => $request->discount_percentage,
//             'discount_amount' => $request->discount_amount,
//             'valid_from' => $request->valid_from,
//             'valid_until' => $request->valid_until,
//             'is_active' => true,
//         ]);

//         return response()->json(['offer' => $offer]);
//     }

//     public function update(Request $request, Offer $offer)
//     {
//         if ($offer->offerable->user_id !== auth()->id()) {
//             return response()->json(['message' => 'Unauthorized'], 403);
//         }

//         $request->validate([
//             'title' => 'string',
//             'description' => 'string',
//             'discount_percentage' => 'nullable|numeric|min:0|max:100',
//             'discount_amount' => 'nullable|numeric|min:0',
//             'valid_from' => 'date',
//             'valid_until' => 'date|after:valid_from',
//             'is_active' => 'boolean',
//         ]);

//         $offer->update($request->all());

//         return response()->json(['offer' => $offer]);
//     }
// }
