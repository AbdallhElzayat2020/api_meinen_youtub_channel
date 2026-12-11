<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Requests\Api\Cart\AddtoCartRequest;
use App\Http\Resources\CartItemResource;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function cart_products()
    {
        $user = auth()->user();
        if (!$user) {
            return ApiResponse::sendResponse(401, 'Unauthorized', []);
        }

        $cartItems = $user->cartItems()->with('product')->latest()->paginate(12);
        if (!$cartItems) {
            return ApiResponse::sendResponse(404, 'No cart items found', []);
        }
        return ApiResponse::sendResponse(200, 'Cart items retrieved successfully', CartItemResource::collection($cartItems));
    }

    public function add_to_cart(Request $request, $product_id)
    {
        $user = $request->user();
        if (!$user) {
            return ApiResponse::sendResponse(401, 'Unauthorized', []);
        }

        $request->validate([
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:99'],
        ]);

        $quantity = $request->input('quantity', 1);

        return DB::transaction(function () use ($user, $product_id, $quantity) {
            $product = Product::active()->find($product_id);
            if (!$product) {
                return ApiResponse::sendResponse(404, 'Product not found', []);
            }

            $cartItem = CartItem::where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->first();

            // Calculate the new quantity based on the existing cart item
            $newQuantity = $cartItem ? ($cartItem->quantity + $quantity) : $quantity;

            if ($newQuantity > 99) {
                return ApiResponse::sendResponse(422, 'Quantity exceeds the maximum of 99', []);
            }

            // Check if the product has a stock limit and if the new quantity exceeds it
            if (isset($product->stock) && $newQuantity > $product->stock) {
                return ApiResponse::sendResponse(409, 'Insufficient stock', []);
            }

            if ($cartItem) {
                $cartItem->update(['quantity' => $newQuantity]);

                return ApiResponse::sendResponse(200, 'Cart updated successfully', [
                    'item' => new CartItemResource($cartItem->load('product')),
                ]);
            }

            $cartItem = CartItem::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => $newQuantity,
            ]);

            return ApiResponse::sendResponse(201, 'Product added to cart successfully', [
                'item' => new CartItemResource($cartItem->load('product')),
            ]);
        });
    }

    public function remove_from_cart($product_id)
    {
        $user = auth()->user();
        if (!$user) {
            return ApiResponse::sendResponse(401, 'Unauthorized', []);
        }

        $product = Product::where('id', $product_id)->first();
        if (!$product) {
            return ApiResponse::sendResponse(404, 'Product not found', []);
        }

        $cartItem = CartItem::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if (!$cartItem) {
            return ApiResponse::sendResponse(404, 'Product not found in cart', []);
        }

        $cartItem->delete();

        return ApiResponse::sendResponse(200, 'Product removed from cart successfully', []);
    }

    public function clear_cart()
    {
        $user = auth()->user();
        if (!$user) {
            return ApiResponse::sendResponse(401, 'Unauthorized', []);
        }

        $user->cartItems()->delete();

        return ApiResponse::sendResponse(200, 'Cart cleared successfully', []);
    }
}
