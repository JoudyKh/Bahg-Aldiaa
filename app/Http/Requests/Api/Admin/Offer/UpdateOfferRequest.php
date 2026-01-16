<?php

namespace App\Http\Requests\Api\Admin\Offer;

use Illuminate\Foundation\Http\FormRequest;
/**
 * @OA\Schema(
 *     schema="UpdateOfferRequest",
 *     type="object",
 *     @OA\Property(property="ar_name", type="string", maxLength=255, example="exampleValueAR"),
 *     @OA\Property(property="en_name", type="string", maxLength=255, example="exampleValueEN"),
 *     @OA\Property(property="discount", type="double", minimum=0, maximum=100),
 *     @OA\Property(property="ar_description", type="string",maxLength=255, example="exampleValueAR"),
 *     @OA\Property(property="en_description", type="string", maxLength=255, example="exampleValueEN"),
 *     @OA\Property(property="image", type="string", format="binary"),  
 * )
 */
class UpdateOfferRequest extends FormRequest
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
            'ar_name'  => ['string' , 'max:255'],
            'en_name'  => ['string' , 'max:255'],
            'discount'  => ['integer' , 'min:0' , 'max:100'],
            'ar_description' => ['string' , 'max:255'],
            'en_description' => ['string' , 'max:255'],
            'image' => ['image'],
        ];
    }
}
