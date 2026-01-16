<?php

namespace App\Services\App\Cart;
use App\Http\Requests\Api\App\Cart\CreateCartItemRequest;
use App\Http\Requests\Api\App\Cart\UpdateCartItemRequest;
use App\Models\Product;
use App\Models\User;
use App\Models\CartItem;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\CartItemResource;
use Illuminate\Foundation\Http\FormRequest;

class CartItemService
{
    public function getForCurrentUser()
    {
        $items = auth('sanctum')->user()->cartProducts;
        $pivotData = $items->map(function ($item) {
            return $item->pivot;
        });  
        return CartItemResource::collection($pivotData) ;
    }
    public function store(CreateCartItemRequest $request)
    {
        $data = $request->validated();
        $user = auth('sanctum')->user();
        $product = Product::findOrFail($data['product_id']);
        if($data['count'] > $product->quantity)
        throw new \Exception(__('messages.invalid_count'), 404); 
    
        $cartItem = $user->cartProducts()->where('product_id', $data['product_id'])->first();
        if ($cartItem) {
            $user->cartProducts()->updateExistingPivot($data['product_id'], [
                'count' => $cartItem->pivot->count + $data['count']
            ]);
        } else {
            $user->cartProducts()->attach($data['product_id'], ['count' => $data['count']]);
        }
        $cartItem = $user->cartProducts()->where('product_id', $data['product_id'])->first();
        return CartItemResource::make($cartItem->pivot);
    }
    public function update(UpdateCartItemRequest $request)
{
    $data = $request->validated();
    $user = auth('sanctum')->user();
    $product = Product::findOrFail($data['product_id']);

    if ($data['count'] > $product->quantity) {
        throw new \Exception(__('messages.invalid_count'), 404);
    }

    $cartItem = $user->cartProducts()->where('product_id', $data['product_id'])->first();

    if ($cartItem) {
        $user->cartProducts()->updateExistingPivot($data['product_id'], [
            'count' => $data['count']
        ]);

        $updatedCartItem = $user->cartProducts()->where('product_id', $data['product_id'])->first();

        return CartItemResource::make($updatedCartItem->pivot);
    } else {
        throw new \Exception(__('messages.cart_item_not_found'), 404);
    }
}
}
