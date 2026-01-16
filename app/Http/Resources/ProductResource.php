<?php

namespace App\Http\Resources;

use App\Constants\Constants;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ProductResource extends JsonResource
{


    /**
     * Transform the resource into an array.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Pagination\AbstractPaginator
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

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $array = [
            'id' => $this->id,
            'brand' =>SingleSectionResource::make( $this->section->first()),
            'image' => $this->image,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'is_special' => $this->is_special,
            'qr' => $this->qr,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
        if ($this?->pivot?->count)
            $array['count'] = $this->pivot->count;
            if (Auth::check()) {
                $array['is_favorite'] = Auth::user()->favorites()->where('product_id', $this->id)->exists();
            } else {
                $array['is_favorite'] = false;
            }
        if (Auth::user() && Auth::user()->hasRole(Constants::ADMIN_ROLE)) {
            $array['ar_name'] = $this->getTranslation('name', 'ar');
            $array['en_name'] = $this->getTranslation('name', 'en');
            $array['ar_description'] = $this->getTranslation('description', 'ar');
            $array['en_description'] = $this->getTranslation('description', 'en');
        } else {
            $array['name'] = $this->name;
            $array['description'] = $this->description;
        }
        if ($this->deleted_at) {
            $array['deleted_at'] = $this->deleted_at;
        }
//        $array['sub_section'] = SectionResource::collection($this->section);

        return $array;
    }
}
