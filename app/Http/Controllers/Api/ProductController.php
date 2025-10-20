<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        return Product::active()->get();
    }

    public function archived() {
        return Product::archived()->get();
    }

    public function store(Request $request) {
        $product = Product::create($request->all());
        return response()->json($product, 201);
    }

    public function show(Product $product) {
        return $product;
    }

    public function update(Request $request, Product $product) {
        $product->update($request->all());
        return response()->json($product);
    }

    public function archive(Product $product) {
        $product->archive();
        return response()->json(['message' => 'Product archived successfully']);
    }

    public function restore($id) {
        $product = Product::archived()->findOrFail($id);
        $product->restore();
        return response()->json(['message' => 'Product restored successfully']);
    }

    public function destroy(Product $product) {
        $product->delete();
        return response()->json(null, 204);
    }
}