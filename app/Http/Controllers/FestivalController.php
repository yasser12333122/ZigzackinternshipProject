<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Festival;
use App\Models\User;


class FestivalController extends Controller
{
    public function createFestival(Request $request)
    {

        $user = User::find($request->user_id);

    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }

    if ( $user->role_id !== 2) {
        return response()->json([
            'error' => 'Unauthorized. Only festival organizers can create a festival.'
        ], 403);
    }


        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'user_id' => 'required|exists:users,id', // Ensure user_id exists in users table
            'location' => 'required|string|max:255',
        ]);


        $festival = Festival::create([
            'name' => $request->name,
            'location' => $request->location,
            'start_date' => $request->date,
            'user_id' => $request->user_id,
        ]);

        return response()->json([
            'message' => 'Festival created successfully.',
            'festival' => $festival,
        ]);
    }
    public function listFestivals()
    {
        $festivals = Festival::all();
        return response()->json($festivals);
    }

    public function showFestivalById($id)
    {
        $festival = Festival::find($id);

        if (!$festival) {
            return response()->json(['error' => 'Festival not found'], 404);
        }

        return response()->json($festival);
    }

    public function updateFestival(Request $request, $id)
    {
        $user = User::find($request->user_id);

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        if ($user->role_id !== 2) {
            return response()->json([
                'error' => 'Unauthorized. Only festival organizers can update a festival.'
            ], 403);
        }
        $festival = Festival::find($id);
        if (!$festival) {
            return response()->json(['error' => 'Festival not found'], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'date' => 'sometimes|required|date',
            'location' => 'sometimes|required|string|max:255',
        ]);

        $festival->update($request->only(['name', 'date', 'location']));

        return response()->json([
            'message' => 'Festival updated successfully.',
            'festival' => $festival,
        ]);
    }

    public function deleteFestival(Request $request, $id)
    {
         $user = User::find($request->user_id);

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        if ($user->role_id !== 2) {
            return response()->json([
                'error' => 'Unauthorized. Only festival organizers can update a festival.'
            ], 403);
        }
        $festival = Festival::find($id);
        if (!$festival) {
            return response()->json(['error' => 'Festival not found'], 404);
        }

        $festival->delete();

        return response()->json(['message' => 'Festival deleted successfully.']);
    }

}


