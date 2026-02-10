<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $products = Product::with('user')->get();
        } else {
            $products = Product::where('user_id', $user->id)->get();
        }

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        $product = Product::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        return response()->json($product, 201);
    }

    public function update(Request $request, Product $product)
    {
        $user = auth()->user();

        if ($user->role !== 'admin' && $product->user_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        $product->update($request->only('name', 'description', 'price'));

        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        $user = auth()->user();

        if ($user->role !== 'admin' && $product->user_id !== $user->id) {
            abort(403);
        }

        $product->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
