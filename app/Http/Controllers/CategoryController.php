<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
   public function createCategory(Request $request)
   {
       $request->validate([
           'name' => 'required|string|max:255|unique:categories',
       ]);

       $category = Category::create([
           'name' => $request->name,
       ]);

       return response()->json([
           'message' => 'Category created successfully.',
           'category' => $category,
       ]);
   }

   public function listCategories()
   {
       $categories = Category::all();
       return response()->json($categories);
   }

   public function showCategoryById($id)
   {
       $category = Category::findOrFail($id);
       return response()->json($category);
   }

   public function updateCategory(Request $request, $id)
   {
     $category = Category::findOrFail($id);
         if (!$category) {
              return response()->json(['message' => 'Category not found'], 404);
         }
       $request->validate([
           'name' => 'required|string|max:255|unique:categories,name,' . $id,
       ]);


       $category->update(['name' => $request->name]);

       return response()->json([
           'message' => 'Category updated successfully.',
           'category' => $category,
       ]);
   }

   public function deleteCategory($id)
   {
       $category = Category::findOrFail($id);
       if (!$category) {
           return response()->json(['message' => 'Category not found'], 404);
       }

       $category->delete();

       return response()->json(['message' => 'Category deleted successfully.']);
   }
}
