<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Enums\ReviewStatus;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    public function index(): JsonResponse
    {
        $reviews = Review::with('user')->latest()->get();
        return response()->json($reviews);
    }

    public function updateStatus(Request $request, Review $review): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', array_column(ReviewStatus::cases(), 'value')),
        ]);

        $review->update([
            'status' => ReviewStatus::from($request->status),
        ]);

        return response()->json($review);
    }

    public function getAllStatuses(): JsonResponse
    {
        $statuses = collect(ReviewStatus::cases())->map(function ($status) {
            return [
                'value' => $status->value,
                'label' => $status->getLabel(),
                'color' => $status->getColor(),
            ];
        });

        return response()->json($statuses);
    }
}
