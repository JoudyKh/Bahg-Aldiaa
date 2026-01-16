<?php

namespace App\Http\Resources;

use App\Constants\Constants;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class OrderResource extends JsonResource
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
            'id' => $this->id,
            'user' => UserRecourse::make($this->user),
            'total_price' => $this->total_price,
            'location' => $this->location,
            'products' => ProductResource::collection($this->order_products),
        ];
        if(Auth::user() && Auth::user()->hasRole(Constants::ADMIN_ROLE)){
            $array['ar_status'] = $this->getTranslation('status', 'ar');
            $array['en_status'] = $this->getTranslation('status', 'en');
        }else{
            $array['status'] = $this->status;
        }
        return $array;
    }
}
