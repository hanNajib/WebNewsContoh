<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $category = Category::all();
        return response()->json([
            'message' => 'List of categories',
            'data' => $category
        ], 200);
    }

    public function create(Request $request){
        $request->validate([
            'name' => 'required|string|unique:categories,name',
        ]);
        $category = Category::create([
            'name' => $request->name,
        ]);

        return response()->json([
            'message' => 'Category created successfully',
            'data' => $category
        ], 201);
        
    }

    public function delete(Request $request, $id) {
        $category = Category::find($id);
        if(!$category) {
            return response()->json([
                'message' => 'Category not found'
            ], 404);
        }

        $category->delete();
        return response()->json([
            'message' => 'Category deleted successfully'
        ], 200);
    }

    public function update(Request $request, $id){
        $category = Category::find($id);
        if(!$category) {
            return response()->json([
                'message' => 'Category not found'
            ], 404);
        }

        $request->validate([
            'name' => 'required|string|unique:categories,name,'.$category->id,
        ]);

        $category->update([
            'name' => $request->name,
        ]);

        return response()->json([
            'message' => 'Category updated successfully',
            'data' => $category
        ], 200);
    }

    public function getById($id){
        $category = Category::find($id);
        if(!$category) {
            return response()->json([
                   'message' => 'Category not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Category found',
            'data' => $category
        ], 200);
    }
}

