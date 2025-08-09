<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
   public function login(Request $request)
{
    $request->validate([
         'email' => 'required|string|email',
        'password' => 'required',

    ]);

     $user = User::where('email', $request->email)->first(); // iza email mawjood kafe

    if (!$user || !Hash::check($request->password, $user->password)) { // check if user exists and password matches
        return response()->json(['message' => 'Invalid credentials.'], 401);
    }
    $token = $user->createToken('token')->plainTextToken;

    return response()->json([
        'message' => 'Login successful.',
        'user' => $user,
        'token' => $token,
    ]);
}

    public function register(Request $request)

{

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'role_id' => 'required|exists:roles,id',   // shoof iza role_id mawjood b roles table
    ]);

    $user = User::create([
        'name' => $request->name,
        'role_id' => $request->role_id, // Assuming role_id is passed in the request
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);
   $token = $user->createToken('token')->plainTextToken;


    return response()->json([
        'message' => 'User registered successfully.',
        'user' => $user,
         'token' => $token,
    ]);
}
}






