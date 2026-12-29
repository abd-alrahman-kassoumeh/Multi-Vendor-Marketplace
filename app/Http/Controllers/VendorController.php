<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVendorRequest;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function index(): View
    {
        $vendors = Vendor::latest()->with('user')->get();

        return view('vendors.index' , ['vendors' => $vendors]);
    }

    public function show(Vendor $vendor): View
    {
        $products = $vendor->products;

        return view('vendors.show' , ['vendor' => $vendor , 'products' => $products]);
    }

    public function create(): View
    {
        return view('vendors.create');
    }

    public function store(StoreVendorRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();

        $vendor = $request->user()->vendor()->create($validatedData);

        return redirect()->route('vendors.show' , ['vendor' => $vendor]);
    }

    public function edit(Vendor $vendor): View
    {
        return view('vendors.edit' , ['vendor' => $vendor]);
    }

    public function update(StoreVendorRequest $request , Vendor $vendor): RedirectResponse
    {
        $validatedData = $request->validated();

        $vendor->update($validatedData);

        return redirect()->route('vendors.show' , ['vendor' => $vendor]);
    }
}
