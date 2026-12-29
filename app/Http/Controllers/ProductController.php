<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['tags' , 'vendor'])->get();

        return view('products.index' , ['products' => $products]);
    }

    public function show(Product $product): View
    {
        return view('products.show' , ['product' => $product]);
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();

        DB::transaction(function () use ($validatedData) {
            $product = Auth::user()->vendor->products()->create(Arr::except($validatedData , 'tags'));

            $product->addTags($validatedData);
        });

        return redirect()->route('home');
    }

    public function edit(Product $product): View
    {
        return view('products.edit' , ['product' => $product]);
    }

    public function update(StoreProductRequest $request , Product $product): RedirectResponse
    {
        $validatedData = $request->validated();

        DB::transaction(function () use ($validatedData , $product) {
            $product->update(Arr::except($validatedData , 'tags'));

            $product->tags()->detach();

            $product->addTags($validatedData);
        });

        return redirect()->route('home');
    }

    public function destroy(Product $product): RedirectResponse
    {
        Product::destroy($product->id);

        return redirect()->route('products.myProducts');
    }
}
