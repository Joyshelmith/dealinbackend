<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Public: all products
    public function index(Request $request)
    {
        $query = Product::with('user:id,name')
            ->where('status', 'active');

        if ($request->category) {
            $query->where('category', $request->category);
        }

        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->latest()->get());
    }

    // Public: single product
    public function show($id)
    {
        $product = Product::with('user:id,name')->findOrFail($id);
        return response()->json($product);
    }

    // Seller: post a new product
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:1',
            'category'    => 'required|string|max:100',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $path     = $request->file('image')->store('products', 'public');
            $imageUrl = url(Storage::url($path)); // ✅ full absolute URL
        }

        $product = Product::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'description' => $request->description,
            'price'       => $request->price,
            'category'    => $request->category,
            'image_url'   => $imageUrl,
            'status'      => 'active',
        ]);

        return response()->json([
            'message' => 'Product posted successfully',
            'data'    => $product,
        ], 201);
    }

    // Seller: update their product
    public function update(Request $request, $id)
    {
        $product = Product::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price'       => 'sometimes|numeric|min:1',
            'category'    => 'sometimes|string|max:100',
            'status'      => 'sometimes|in:active,inactive',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($product->image_url) {
                $oldPath = str_replace('/storage/', '', parse_url($product->image_url, PHP_URL_PATH));
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('image')->store('products', 'public');
            $product->image_url = url(Storage::url($path)); // ✅ full absolute URL
        }

        $product->update($request->only([
            'title', 'description', 'price', 'category', 'status',
        ]));

        return response()->json([
            'message' => 'Product updated',
            'data'    => $product->fresh(),
        ]);
    }

    // Seller: delete their product
    public function destroy($id)
    {
        $product = Product::where('id', $id)
                          ->where('user_id', Auth::id())
                          ->firstOrFail();

        // ✅ Delete image from storage using image_url
        if ($product->image_url) {
            $oldPath = str_replace('/storage/', '', parse_url($product->image_url, PHP_URL_PATH));
            Storage::disk('public')->delete($oldPath);
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }

    // Seller: their own products
    public function myProducts()
    {
        $products = Product::where('user_id', Auth::id())
            ->latest()
            ->get();

        return response()->json(['data' => $products]); // ✅ wrapped in 'data'
    }
}