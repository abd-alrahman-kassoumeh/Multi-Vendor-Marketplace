<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::latest()->with(['tags' , 'vendor'])->get();

        return response()->json($products);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json($product->load(['tags' , 'vendor']));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $validatedData = $request->validated();

        $product = DB::transaction(function () use ($validatedData): Product {
            $product = Auth::user()->vendor->products()->create(Arr::except($validatedData , 'tags'));

            $product->addTags($validatedData);

            return $product;
        });

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product->load(['tags' , 'vendor'])]);
    }

    public function edit(Product $product): View
    {
        return view('products.edit' , ['product' => $product]);
    }

    public function update(StoreProductRequest $request , Product $product): JsonResponse
    {
        $validatedData = $request->validated();

        DB::transaction(function () use ($validatedData , $product) {
            $product->update(Arr::except($validatedData , 'tags'));

            $product->tags()->detach();

            $product->addTags($validatedData);
        });

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product->load(['tags' , 'vendor'])]);
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }
}
