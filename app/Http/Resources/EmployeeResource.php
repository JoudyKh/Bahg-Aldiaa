<?php

namespace App\Http\Resources;

use App\Constants\Constants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return \Illuminate\Pagination\AbstractPaginator|\Illuminate\Http\Resources\Json\AnonymousResourceCollection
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
            'image' => $this->image,
        ];
        if(Auth::user() &&  Auth::user()->hasRole(Constants::ADMIN_ROLE)){
            $array['ar_name'] = $this->getTranslation('name', 'ar');
            $array['en_name'] = $this->getTranslation('name', 'en');
            $array['ar_job'] = $this->getTranslation('job', 'ar');
            $array['en_job'] = $this->getTranslation('job', 'en');
        }else{
            $array['name'] = $this->name;
            $array['job'] = $this->job;
        }
        if($this->deleted_at)
        $array['deleted_at'] = $this->deleted_at;
        return $array;
    }
}
