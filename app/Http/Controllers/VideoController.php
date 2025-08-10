<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
class VideoController extends Controller
{
    public function createVideo(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'distribution_type_id' => 'required|exists:distribution_types,id',
            'title' => 'required|string|max:255',
            'video_url' => 'required|url',
            'description' => 'nullable|string',
            'duration' => 'required|integer',
        ]);
        $video = Video::create([
            'user_id' => $request->user_id,
            'category_id' => $request->category_id,
            'distribution_type_id' => $request->distribution_type_id,
            'title' => $request->title,
            'video_url' => $request->video_url,
            'description' => $request->description,
            'duration' => $request->duration,
        ]);

        return response()->json([
            'message' => 'Video created successfully.',
            'video' => $video,
        ]);
    }

    public function listVideos()
    {
        $videos = Video::with(['user', 'category', 'distributionType'])->get(); // Fetch all videos with their related user, category, and distribution type

        if ($videos->isEmpty()) {
            return response()->json(['message' => 'No videos found'], 404);
        }
        return response()->json($videos);
    }
    public function showVideoById($id)
    {
        $video = Video::findOrFail($id);
        if (!$video) {
            return response()->json(['message' => 'Video not found'], 404);
        }
        return response()->json($video);
    }
    public function updateVideo(Request $request, $id)
    {
        $video = Video::findOrFail($id);
        if (!$video) {
            return response()->json(['message' => 'Video not found'], 404);
        }
        if ($video->user_id !== (int)$request->user_id) {
            return response()->json(['message' => 'Unauthorized to update this video'], 403);
        }


        $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'distribution_type_id' => 'required|exists:distribution_types,id',
            'title' => 'required|string|max:255',
            'video_url' => 'required|url',
            'description' => 'nullable|string',
            'duration' => 'required|integer',
        ]);
        $video->update($request->all());
        return response()->json([
            'message' => 'Video updated successfully.',
            'video' => $video,
        ]);
    }
    public function deleteVideo(Request $request,$id)
    {
        $video = Video::findOrFail($id);
        if (!$video) {
            return response()->json(['message' => 'Video not found'], 404);
        }
          if ($video->user_id !== (int)$request->user_id) {
            return response()->json(['message' => 'Unauthorized to update this video'], 403);
        }
        $video->delete();
        return response()->json(['message' => 'Video deleted successfully.']);
    }
}
