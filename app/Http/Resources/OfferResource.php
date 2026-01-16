<?php

namespace App\Http\Resources;

use App\Constants\Constants;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
/**
 * @OA\Schema(
 *     schema="OfferResource",
 *     type="object",
 *     title="Offer",
 *     required={"name", "description", "discount", "image"},
 *     @OA\Property(property="name", type="string"),
 *     @OA\Property(property="description", type="string"),
 *     @OA\Property(property="discount", type="integer"),
 *     @OA\Property(property="deleted_at", type="string", format="date-time", example="2023-01-01T00:00:00Z"),
 *     @OA\Property(property="image", type="string", example="exampleImageUrl"),
 * )
 */
class OfferResource extends JsonResource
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
        $array = [
            'id' => $this->id ,
            'discount' => $this->discount ,
            'image' => $this->image ,
        ];
        if(Auth::user() && Auth::user()->hasRole(Constants::ADMIN_ROLE)){
            $array['ar_name'] = $this->getTranslation('name', 'ar');
            $array['en_name'] = $this->getTranslation('name', 'en');
            $array['ar_description'] = $this->getTranslation('description', 'ar');
            $array['en_description'] = $this->getTranslation('description', 'en');
        }
        else{
            $array['name'] = $this->name;
            $array['description'] = $this->description;
        }
        
        if($this->deleted_at)
            $array['deleted_at'] = $this->deleted_at ;
        return $array;
    }
}
