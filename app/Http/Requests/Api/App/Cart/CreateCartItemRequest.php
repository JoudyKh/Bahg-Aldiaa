<?php

namespace App\Http\Requests\Api\App\Cart;

use Illuminate\Foundation\Http\FormRequest;

 /**
 * @OA\Schema(
 *     schema="CreateCartItemRequest",
 *     type="object",
 *     title="create cart with items",
 *     description="Request body for store slider image",
 *             @OA\Property(
*                     property="product_id",
*                     description="item id",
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
class CreateCartItemRequest extends FormRequest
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
            'product_id' => ['required' , 'integer' , 'exists:products,id'] ,
            'count' => ['integer'] ,
        ];
    }
}
