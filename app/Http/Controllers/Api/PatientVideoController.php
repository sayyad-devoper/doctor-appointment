<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;

class PatientVideoController extends Controller
{
    public function index()
    {
        $videos = Video::where('status', 1)->latest()->get();
        return response()->json($videos);
    }

    public function updateViews(Request $request, Video $video)
    {
        $video->increment('views');
        return response()->json(['message' => 'Views updated successfully']);
    }

    public function updateLikes(Request $request, Video $video)
    {
        $video->increment('likes');
        return response()->json(['message' => 'Likes updated successfully']);
    }

    public function updateDislikes(Request $request, Video $video)
    {
        $video->increment('dislikes');
        return response()->json(['message' => 'Dislikes updated successfully']);
    }
}
