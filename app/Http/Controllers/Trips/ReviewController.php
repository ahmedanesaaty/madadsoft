<?php

namespace App\Http\Controllers\Trips;

use App\Http\Controllers\Controller;
use App\Models\Trips\Review;
use Illuminate\Http\Request;

// class ReviewController extends Controller
// {
//     public function store(Request $request)
//     {
//         $request->validate([
//             'reviewable_type' => 'required|in:hotel,company',
//             'reviewable_id' => 'required|integer',
//             'rating' => 'required|integer|between:1,5',
//             'comment' => 'nullable|string',
//         ]);

//         $reviewableType = $request->reviewable_type === 'hotel' ? Hotel::class : Company::class;
//         $reviewable = $reviewableType::findOrFail($request->reviewable_id);

//         $review = Review::create([
//             'user_id' => auth()->id(),
//             'reviewable_type' => $reviewableType,
//             'reviewable_id' => $reviewable->id,
//             'rating' => $request->rating,
//             'comment' => $request->comment,
//         ]);

//         // Update average rating
//         $avgRating = $reviewable->reviews()->avg('rating');
//         $reviewable->update(['rating' => $avgRating]);

//         return response()->json(['review' => $review]);
//     }

//     public function getReviews(Request $request)
//     {
//         $request->validate <boltAction type="file" filePath="app/Http/Controllers/Api/ReviewController.php">
//         $request->validate([
//             'reviewable_type' => 'required|in:hotel,company',
//             'reviewable_id' => 'required|integer',
//         ]);

//         $reviewableType = $request->reviewable_type === 'hotel' ? Hotel::class : Company::class;
//         $reviews = Review::where('reviewable_type', $reviewableType)
//             ->where('reviewable_id', $request->reviewable_id)
//             ->with('user')
//             ->latest()
//             ->paginate(15);

//         return response()->json(['reviews' => $reviews]);
//     }
// }
