<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="CartItemResource",
 *     type="object",
 *     @OA\Property(
 *         property="id",
 *         description="Unique identifier of the cart item",
 *         type="integer",
 *         example=1
 *     ),
 *     @OA\Property(
 *         property="count",
 *         description="The quantity of the product in the cart",
 *         type="integer",
 *         example=2
 *     ),
 *     @OA\Property(
 *         property="product",
 *         description="Product details associated with the cart item",
 *         type="object"
 *     )
 * )
 */

class CartItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public static function collection($data)
    {
        /*
        This simply checks if the given data is and instance of Laravel's paginator classes
         and if it is,
        it just modifies the underlying collection and returns the same paginator instance
        */
        if (is_a($data, \Illuminate\Pagination\AbstractPaginator::class)) {
            $data->setCollection(
                $data->getCollection()->map(function ($listing) {
                    return new static($listing);
                })
            );
            return $data;
        }

        return parent::collection($data);
    }
    public function toArray(Request $request): array
    {
        $array = [
            'id' => $this->id , 
            'count' => $this->count ,
            'cart_products_count' => auth()->user()->countDistinctCartProducts(),
            'product' => ProductResource::make(auth()->user()->cartProducts()->where('product_id', $this->product_id)->first()) ,
        ];
        return $array;

    }
}
