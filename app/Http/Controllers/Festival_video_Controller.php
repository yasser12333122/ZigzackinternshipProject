<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Festival_Video;
use App\Models\Festival;
use App\Models\Video;

class Festival_video_Controller extends Controller
{
    public function addVideoToFestival(Request $request){

    $request->validate([
        'festival_id' => 'required|exists:festivals,id',
        'video_id' => 'required|exists:videos,id',
    ]);
    $video=Video::find($request->video_id); // mawjoof video ? iza ee kafe
    if (!$video) {
        return response()->json(['error' => 'Video not found'], 404);

    }
    $user= User::find($video->user_id); // benjeb user id men video men 5elel relation beyneton
    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }
     if ($user->role_id !== 1 || $video->distribution_type_id !== 1) {
        return response()->json([
            'error' => 'Only content creators can add videos with festival distribution type.'
        ], 403);
    }
    $festivalVideo = Festival_Video::create([
        'festival_id' => $request->festival_id,
        'video_id' => $request->video_id,
    ]);

    return response()->json([
        'message' => 'Video added to festival successfully.',
        'festival_video' => $festivalVideo,
    ]);
    }
   
    public function listFestivalVideos()
    {
        $festivalVideos = Festival_Video::all();
        return response()->json($festivalVideos);
    }
    public function getVideosByFestival($id)
    {
        $festivalVideos =Festival_Video::find($id);
        if (!$festivalVideos) {
            return response()->json(['message' => 'Festival not found'], 404);
        }
        $videos = $festivalVideos;
        return response()->json($videos);
    }
public function deleteFestivalVideo(Request $request, $videoId)
{
    $festivalVideo = Festival_Video::findorFail($videoId);
    if (!$festivalVideo) {
        return response()->json(['message' => 'Festival video not found'], 404);
    }

    $festivalVideo->delete();

    return response()->json(['message' => 'Festival video deleted successfully.']);

}};
