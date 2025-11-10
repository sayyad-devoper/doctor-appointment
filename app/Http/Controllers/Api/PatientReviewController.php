<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Enums\ReviewStatus;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PatientReviewController extends Controller
{
    public function index(): JsonResponse
    {
        $reviews = Review::with('user')
            ->where('status', ReviewStatus::Approved)
            ->latest()
            ->get();

        return response()->json($reviews);
    }

    public function create(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $review = Review::create([
            'message' => $request->message,
            'rating' => $request->rating,
            'status' => ReviewStatus::Pending,
            'user_id' => auth()->id(),
        ]);

        return response()->json($review, 201);
    }
}
