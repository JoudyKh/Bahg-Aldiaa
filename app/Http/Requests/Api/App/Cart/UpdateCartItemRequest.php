<?php

namespace App\Http\Requests\Api\App\Cart;

use Illuminate\Foundation\Http\FormRequest;

 /**
 * @OA\Schema(
 *     schema="UpdateCartItemRequest",
 *     type="object",
 *     title="update cart item (product) count",
 *             @OA\Property(
*                     property="product_id",
*                     type="integer",
*                     example="1"
*                 ),
 *             @OA\Property(
*                     property="count",
*                     description="count of item",
*                     type="integer",
*                     example="10"
*                 ),
 * )
 */
class UpdateCartItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', 'exists:cart_items,product_id,user_id,' . auth()->id()],
            'count' => ['required', 'integer', 'min:1'], 
        ];
    }
}
