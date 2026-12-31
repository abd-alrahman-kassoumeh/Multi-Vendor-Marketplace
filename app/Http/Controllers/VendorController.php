<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVendorRequest;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function index(): JsonResponse
    {
        $vendors = Vendor::latest()->with('user')->get();

        return response()->json($vendors);
    }

    public function show(Vendor $vendor): JsonResponse
    {
        $vendor->load(['user' , 'products']);

        return response()->json($vendor);
    }

    public function create(): View
    {
        return view('vendors.create');
    }

    public function store(StoreVendorRequest $request): JsonResponse
    {
        $validatedData = $request->validated();

        $vendor = $request->user()->vendor()->create($validatedData);

        return response()->json([
            'message' => 'Vendor created successfully',
            'vendor' => $vendor
        ]);
    }

    public function edit(Vendor $vendor): View
    {
        return view('vendors.edit' , ['vendor' => $vendor]);
    }

    public function update(StoreVendorRequest $request , Vendor $vendor): JsonResponse
    {
        $validatedData = $request->validated();

        $vendor->update($validatedData);

        return response()->json([
            'message' => 'Vendor updated successfully',
            'vendor' => $vendor
        ]);
    }

    public function destroy(Vendor $vendor): JsonResponse
    {
        $vendor->delete();

        return response()->json(['message' => 'Vendor deleted successfully']);
    }
}
