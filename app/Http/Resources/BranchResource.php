<?php

namespace App\Http\Resources;

use App\Constants\Constants;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

/**
 * @OA\Schema(
 *     schema="BranchResource",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(
 *         property="images",
 *         type="array",
 *         @OA\Items(type="string", example="image_url")
 *     ),
 *     @OA\Property(property="name", type="object",
 *         @OA\Property(property="en", type="string", example="exampleValueEN"),
 *         @OA\Property(property="ar", type="string", example="exampleValueAR")
 *     ),
 *     @OA\Property(property="description", type="object",
 *         @OA\Property(property="en", type="string", example="exampleValueEN"),
 *         @OA\Property(property="ar", type="string", example="exampleValueAR")
 *     ),
 *     @OA\Property(property="location", type="object",
 *         @OA\Property(property="en", type="string", example="exampleValueEN"),
 *         @OA\Property(property="ar", type="string", example="exampleValueAR")
 *     ),
 *     @OA\Property(property="email", type="string", example="exampleEmail@gmail.com"),
 *     @OA\Property(property="phone", type="string", example="+963629842364623"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2023-01-01T00:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2023-01-01T00:00:00Z")
 * )
 */
class BranchResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed> | \Illuminate\Pagination\AbstractPaginator | \Illuminate\Http\Resources\Json\AnonymousResourceCollection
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
        $array =  [
            'id' => $this->id,
            'email' => $this->email,
            'phone' => $this->phone,
            'images' => $this->images,
            'is_special' => $this->is_special,
            'video' => $this->video ,
            'employees' => EmployeeResource::collection($this->employees),
        ];
        if(Auth::user() &&  Auth::user()->hasRole(Constants::ADMIN_ROLE)){
            $array['ar_name'] = $this->getTranslation('name', 'ar');
            $array['en_name'] = $this->getTranslation('name', 'en');
            $array['ar_description'] = $this->getTranslation('description', 'ar');
            $array['en_description'] = $this->getTranslation('description', 'en');
            $array['ar_location'] = $this->getTranslation('location', 'ar');
            $array['en_location'] = $this->getTranslation('location', 'en');
        }else{
            $array['name'] = $this->name;
            $array['description'] = $this->description;
            $array['location'] = $this->location;
        }
        if($this->deleted_at)
            $array['deleted_at'] = $this->deleted_at;
        return $array;
    }
}
