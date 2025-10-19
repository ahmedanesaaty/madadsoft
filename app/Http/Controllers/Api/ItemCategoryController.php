<?php

namespace App\Http\Controllers\API;

use App\Models\Items\ItemCategory;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class ItemCategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = ItemCategory::select('id', 'name', 'code')
            ->where('company_id', auth()->user()->company_id)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }
}
