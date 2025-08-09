<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
 public function createRole(Request $request)
 {
     $request->validate([
         'name' => 'required|string|max:255|unique:roles',
     ]);

     $role = Role::create([
         'name' => $request->name,
     ]);

     return response()->json([
         'message' => 'Role created successfully.',
         'role' => $role,
     ]);
 }
}
