<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ThumbnailController extends Controller
{
    public function storeThumbnail(Request $request)
    {
        // Validate the request (ensure 'thumbnail' is an image and required)
        $request->validate([
            'thumbnail' => 'required|image|max:2048',
        ]);

        // Store the file in the "public/thumbnails" directory
        $path = $request->file('thumbnail')->store('thumbnails', 'public');

        // Generate the URL of the stored file
        $thumbnailUrl = asset('storage/'.$path);

        // Return JSON response with the thumbnail URL
        return response()->json([
            'status' => 'success',
            'message' => 'Thumbnail uploaded successfully',
            'thumbnail_url' => $thumbnailUrl,
        ], 201);
    }

}
