<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{

    public function favorite_products()
    {
        $user = auth()->user();
        if (!$user) {
            return ApiResponse::sendResponse(401, 'Unauthorized', []);
        }

        $products = $user->favoriteProducts()->latest()->paginate(12);
        if (!$products) {
            return ApiResponse::sendResponse(404, 'No favorite products found', []);
        }
        return ApiResponse::sendResponse(200, 'Favorite products retrieved successfully', ProductResource::collection($products));

    } // End Method


    public function add_favorite($product_id)
    {
        // check if user is authenticated
        $user = auth()->user();
        if (!$user) {
            return ApiResponse::sendResponse(401, 'Unauthorized', []);
        }

        // check if product exists in the database
        $product = Product::active()->where('id', $product_id)->first();
        if (!$product) {
            return ApiResponse::sendResponse(404, 'Product not found', []);
        }

        // check if product is already added to favorites
        $alreadyAdded = $user->favoriteProducts()->where('product_id', $product->id)->exists();
        if ($alreadyAdded) {
            return ApiResponse::sendResponse(409, 'Product already added to favorites', []);
        }

        // add product to favorites
        /* syncWithoutDetaching : we can add when the product is not added and ignore when the product is already added */
        try {
            $user->favoriteProducts()->attach($product->id);
        } catch (\Exception $e) {
            if ($e->getCode() === '23000') {
                return ApiResponse::sendResponse(409, 'Product already added to favorites', []);
            }
            throw $e;
        }

        return ApiResponse::sendResponse(201, 'Product added to favorites successfully', []);

    }  // End Method

    public function remove_favorite($product_id)
    {
        $user = auth()->user();
        if (!$user) {
            return ApiResponse::sendResponse(401, 'Unauthorized', []);
        }
        $product = Product::where('id', $product_id)->first();
        if (!$product) {
            return ApiResponse::sendResponse(404, 'Product not found', []);
        }

        // check if product not added to favorites
        $alreadyAdded = $user->favoriteProducts()->where('product_id', $product->id)->exists();
        if (!$alreadyAdded) {
            return ApiResponse::sendResponse(404, 'Product not found in favorites', []);
        }

        // remove product from favorites
        try {
            $user->favoriteProducts()->detach($product->id);
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(500, 'Failed to remove product from favorites', []);
        }

        return ApiResponse::sendResponse(200, 'Product removed from favorites successfully', []);

    } // End Method
}
