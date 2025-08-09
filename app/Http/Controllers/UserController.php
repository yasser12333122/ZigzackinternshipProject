<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
 public function listusers(){
        $users = User::all();   // Fetch all users from the database

 return response()->json([
            'users' => $users,
        ]);
    }
    public function showUserbyid($id){
        $user=User::find($id); // Find user by ID
        if(!$user){
            return response()->json(['message' => 'User not found'], 404);
        }
        return response()->json([
            'user' => $user->name,
            'email' => $user->email,
            'role_id' => $user->role_id,
            'role' => $user->role ? $user->role->name : 'No role assigned',
        ])->setStatusCode(200);
    }
    public function updateuser(Request $request, $id){
        $user = User::find($id);
        if(!$user){
            return response()->json(['message' => 'User not found'], 404);
        }
        $request->validate([
            'name' => 'required|string|max:255',
            'role_id' => 'required|exists:roles,id',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,

        ]);
        $user->update([
            'name' => $request->name,
            'role_id' => $request->role_id,
            'email' => $request->email,

        ]);
        return response()->json([
            'message' => 'User updated successfully.',
            'user' => $user,
        ]);
    }
    public function deleteuser($id){
        $user = User::find($id);
        if(!$user){
            return response()->json(['message' => 'User not found'], 404);
        };
        $user->delete();
        return response()->json(['message' => 'User deleted successfully.']);
    }


}
