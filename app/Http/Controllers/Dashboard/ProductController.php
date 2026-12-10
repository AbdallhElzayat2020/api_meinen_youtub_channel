<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CreateProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Brand;
use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Traits\UploadFileTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    use UploadFileTrait;

    public function __construct(public ProductRepository $productRepository)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = $this->productRepository->getProducts();

        return view('dashboard.pages.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = $this->productRepository->create();
        return view('dashboard.pages.products.create', compact('brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateProductRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        // upload file from UploadFileTrait
        $data['logo'] = $this->uploadFile($request, 'logo', null, 'products');

        $this->productRepository->store($data);
        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        $brand = $product->where('id', $product->brand_id)->first();

        return response()->json([
            'product' => $product,
            'brand' => $brand,
        ]);
        //return view('dashboard.pages.products.show', compact('product', 'brand'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $brands = Brand::active()->get();
        $product = Product::findOrFail($id);
        return view('dashboard.pages.products.edit', compact('product', 'brands'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, $id)
    {
        $data = $request->validated();
        $product = Product::findOrFail($id);
        $oldFile = $product->logo;
        $data['slug'] = Str::slug($data['name']);

        // upload file from UploadFileTrait
        $data['logo'] = $this->uploadFile($request, 'logo', $oldFile, 'products');

        $product->update($data);
        return redirect()->route('products.index')
            ->with('success', 'Product Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        try {
            if ($product->logo) {
                $this->deleteFile($product->logo, 'products');
            }
            $product->delete();
        } catch (\Exception $e) {
            return redirect()->route('products.index')
                ->with('error', 'Failed to delete product: ' . $e->getMessage());
        }

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
