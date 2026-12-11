<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Resources\BrandResource;
use App\Http\Resources\ProductResource;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::active()->isFeatured()->paginate(10);

        if (!$products) {
            return ApiResponse::sendResponse(404, 'No products found', []);
        }

        return ApiResponse::sendResponse(200, 'Products retrieved successfully', ProductResource::collection($products));
    }

    public function show_product($slug)
    {

        $product = Product::active()->where('slug', $slug)->first();
        if (!$product) {
            return ApiResponse::sendResponse(404, 'Product not found', []);
        }
        return ApiResponse::sendResponse(200, 'Product retrieved successfully', new ProductResource($product));
    }

    public function show_products_by_brand($brand_slug)
    {
        $brand = Brand::active()->where('slug', $brand_slug)->first();

        if (!$brand) {
            return ApiResponse::sendResponse(404, 'Brand not found', []);
        }
        $products = Product::active()->where(['brand_id' => $brand->id, 'status' => 'active'])->get();

        if (!$products) {
            return ApiResponse::sendResponse(404, 'No products found for this brand', []);
        }
        return ApiResponse::sendResponse(200, 'Products retrieved successfully', ProductResource::collection($products));
    }

    public function all_brands()
    {
        $brands = Brand::active()->get();

        if (!$brands) {
            return ApiResponse::sendResponse(404, 'No brands found', []);
        }

        return ApiResponse::sendResponse(200, 'Brands retrieved successfully', BrandResource::collection($brands));
    }

    public function get_brand($brand_slug)
    {
        $brand = Brand::active()->where('slug', $brand_slug)->first();

        if (!$brand) {
            return ApiResponse::sendResponse(404, 'Brand not found', []);
        }

        return ApiResponse::sendResponse(200, 'Brand retrieved successfully', new BrandResource($brand));
    }

    public function add_favorite($product_id)
    {
        $product = Product::active()->whereSlug($product_id)->first();

        if (!$product) {
            return ApiResponse::sendResponse(404, 'Product not found', []);
        }
        $user = auth()->user();

        if (!$user) {
            return ApiResponse::sendResponse(401, 'Unauthorized', []);
        }

        $already_added = $user->favoriteProducts()->where('product_id', $product->id)->exists();
        if ($already_added) {
            return ApiResponse::sendResponse(400, 'Product already added to favorites', []);
        }

        $user->favoriteProducts()->attach($product->id);

        return ApiResponse::sendResponse(200, 'Product added to favorites', []);

    } // End Method
}
