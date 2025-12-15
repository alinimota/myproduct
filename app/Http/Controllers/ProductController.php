<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index(Request $request)
    {
        $user = $request->user();

        $products = Product::with('user')
            ->where('user_id', $user->id)
            ->get();

        return response()->json($products, 200);
    }


    public function show(Request $request, $id)
    {
        $user = $request->user();

        $product = Product::with('user')
            ->where('user_id', $user->id)
            ->findOrFail($id);

        return response()->json($product, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'size' => 'required|string|max:50',
            'price' => 'required|numeric',
            'description' => 'required|string',
        ]);

        $user = $request->user();

        $product = $user->products()->create([
            'name' => $request->name,
            'size' => $request->size,
            'price' => $request->price,
            'description' => $request->description,
            'user_id' => $user->id,
        ]);

        return response()->json([
            'message' => 'Product created successfully!',
            'product' => $product
        ], 201);
    }


    public function update(Request $request, $id)
    {
        $user= $request->user();
        $product = Product::
        where('user_id', $user->id)
        ->findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'size' => 'sometimes|string|max:50',
            'price' => 'sometimes|numeric',
            'description' => 'sometimes|string',
            'user_id' => 'sometimes|numeric',
        ]);

        $product->update($request->only(['name', 'size', 'price', 'description', 'user_id']));

        return response()->json([
            'message' => 'Product updated successfully!',
            'product' => $product
        ], 200);
    }

    public function destroy( Request $request , $id)
    {
        $user= $request->user();
        $product = Product::where('user_id', $user->id)
        ->findOrFail($id);
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully!'
        ], 200);
    }
}
