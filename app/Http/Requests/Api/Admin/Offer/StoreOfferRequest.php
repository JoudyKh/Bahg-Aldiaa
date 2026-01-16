<?php

namespace App\Http\Requests\Api\Admin\Offer;

use Illuminate\Foundation\Http\FormRequest;
/**
 * @OA\Schema(
 *     schema="StoreOfferRequest",
 *     type="object",
 *     required={"ar_name", "en_name", "ar_description", "en_description", "image", "discount"},
 *     @OA\Property(property="ar_name", type="string", maxLength=255, example="exampleValueAR"),
 *     @OA\Property(property="en_name", type="string", maxLength=255, example="exampleValueEN"),
 *     @OA\Property(property="discount", type="double", minimum=0, maximum=100),
 *     @OA\Property(property="ar_description", type="string",maxLength=255, example="exampleValueAR"),
 *     @OA\Property(property="en_description", type="string", maxLength=255, example="exampleValueEN"),
 *     @OA\Property(property="image", type="string", format="binary"),  
 * )
 */
class StoreOfferRequest extends FormRequest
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
            'ar_name'  => ['required' , 'string' , 'max:255'],
            'en_name'  => ['required' , 'string' , 'max:255'],
            'discount'  => ['required' , 'integer' , 'min:0' , 'max:100'],
            'ar_description' => ['required' , 'string' , 'max:255'],
            'en_description' => ['required' , 'string' , 'max:255'],
            'image' => ['image'],
        ];
    }
}
