<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::latest()->get();
        return response()->json($videos);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url',
            'thumbnail' => 'nullable|url',
            'description' => 'nullable|string',
            'status' => 'boolean',
        ]);

        $video = Video::create($validatedData);
        return response()->json($video, Response::HTTP_CREATED);
    }

    public function show(Video $video)
    {
        return response()->json($video);
    }

    public function update(Request $request, Video $video)
    {
        $validatedData = $request->validate([
            'name' => 'string|max:255',
            'url' => 'url',
            'thumbnail' => 'nullable|url',
            'description' => 'nullable|string',
            'status' => 'boolean',
        ]);

        $video->update($validatedData);
        return response()->json($video);
    }

    public function destroy($video)
    {
        $video = Video::where('id', $video)->first();

        if ($video) {
            $video->delete();
            return response()->json(null, 204);
        } else {
            return response()->json(['message' => 'Video not found'], 404);
        }
    }
}
