<?php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function createCategory(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|unique:categories,name']);
        $category = Category::create($data);
        return response()->json($category, 201);
    }

    public function readAllCategories()
    {
        return response()->json(Category::all());
    }

    public function readCategory($id)
    {
        $category = Category::find($id);
        if (!$category) return response()->json(['message' => 'Category not found'], 404);
        return response()->json($category);
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) return response()->json(['message' => 'Category not found'], 404);
        $data = $request->validate(['name' => 'required|string|unique:categories,name,'.$id]);
        $category->update($data);
        return response()->json($category);
    }

    public function deleteCategory($id)
    {
        $category = Category::find($id);
        if (!$category) return response()->json(['message' => 'Category not found'], 404);
        $category->delete();
        return response()->json(['message' => 'Category deleted']);
    }
}