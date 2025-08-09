<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Distribution_type;
use App\Models\User;

class DistributionTypeController extends Controller
{
  public function createDistributionType(Request $request)
  {
      $request->validate([
          'name' => 'required|string|max:255|unique:distribution_types',
      ]);

      $distributionType = Distribution_type::create([
          'name' => $request->name,
      ]);

      return response()->json([
          'message' => 'Distribution Type created successfully.',
          'distribution_type' => $distributionType,
      ]);
  }

  public function listDistributionTypes()
  {
      $distributionTypes = Distribution_type::all();
      return response()->json($distributionTypes);
  }

  public function showDistributionTypeById($id)
  {
      $distributionType = Distribution_type::findOrFail($id);
      return response()->json($distributionType);
  }

  public function updateDistributionType(Request $request, $id)
  {
      $distributionType = Distribution_type::findOrFail($id);
      if (!$distributionType) {
          return response()->json(['message' => 'Distribution Type not found'], 404);
      }
      $request->validate([
          'name' => 'required|string|max:255|unique:distribution_types,name,' . $id,
      ]);

      $distributionType->update(['name' => $request->name]);

      return response()->json([
          'message' => 'Distribution Type updated successfully.',
          'distribution_type' => $distributionType,
      ]);
  }

  public function deleteDistributionType($id)
  {
      $distributionType = Distribution_type::findOrFail($id);
      if (!$distributionType) {
          return response()->json(['message' => 'Distribution Type not found'], 404);
      }
      $distributionType->delete();
      return response()->json(['message' => 'Distribution Type deleted successfully.']);
  }


// public function testFunction(){
//     $user = User::where("id",2)->first(); // Fetch user with id 2 from the database
//     return response()->json([
//         'user' => $user ? $user->name : "user not found ",
//         'user_video_upload' => $user->videos()->count(),
//     ]);

// }



}
