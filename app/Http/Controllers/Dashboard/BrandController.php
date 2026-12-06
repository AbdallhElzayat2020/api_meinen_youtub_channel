<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Brands\CreateBrandRequest;
use App\Http\Requests\Brands\UpdateBrandRequest;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = Brand::latest()->paginate(10);
        return view('dashboard.pages.brands.index', compact('brands'));
    } // End Method

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.pages.brands.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateBrandRequest $request)
    {
        $validatedData = $request->validated();

        $validatedData['slug'] = Str::slug($request->name);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = Str::slug($request->name) . '-' . Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('', $filename, 'brands');
            $validatedData['logo'] = $filename;
        }

        // Create the brand
        Brand::create($validatedData);
        return to_route('brands.index')
            ->with('success', 'Brand created successfully!');
    } // End Method

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    } // End Method

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $brand = Brand::findOrFail($id);
        return view('dashboard.pages.brands.edit', compact('brand'));

    } // End Method

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBrandRequest $request, string $id)
    {
        $brand = Brand::findOrFail($id);
        $validatedData = $request->validated();
        $validatedData['slug'] = Str::slug($request->name);
        $old_logo = $brand->logo;

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = Str::slug($request->name) . '-' . Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('', $filename, 'brands');
            $validatedData['logo'] = $filename;

            // Delete the old logo if it exists
            if ($old_logo) {
                Storage::disk('brands')->delete($old_logo);
            }
        }
        $brand->update($validatedData);
        return to_route('brands.index')
            ->with('success', 'Brand updated successfully!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $brand = Brand::findOrFail($id);

            $logo = $brand->logo;
            if ($logo) {
                Storage::disk('brands')->delete($logo);
            }
            $brand->delete();

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'An error occurred while deleting the brand: ' . $e->getMessage());
        }
        return redirect()->back()
            ->with('success', 'Brand deleted successfully!');

    } // End Method
}
