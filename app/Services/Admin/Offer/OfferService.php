<?php

namespace App\Services\Admin\Offer;

use App\Constants\Constants;
use App\Models\Offer;
use App\Http\Resources\OfferResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OfferService
{

    public function __construct()
    {
    }


    public function store(array $data)
    {
        if (request()->hasFile('image')) {
            $data['image'] = request()->file('image')->storePublicly('offers/images', 'public');
        }
        $offer = Offer::create([
            'name' => [
                'ar' => $data['ar_name'],
                'en' => $data['en_name']
            ],
            'description' => [
                'ar' => $data['ar_description'],
                'en' => $data['en_description']
            ],
            'image' => $data['image'],
            'discount' => $data['discount'],
        ]);
        return OfferResource::make($offer);
    }

    public function update(Offer $offer, array $data): bool
    {
        if (isset($data['ar_name'])) {
            $data['name']['ar'] = $data['ar_name'];
        }
        if (isset($data['en_name'])) {
            $data['name']['en'] = $data['en_name'];
        }
        if (isset($data['ar_description'])) {
            $data['description']['ar'] = $data['ar_description'];
        }
        if (isset($data['en_description'])) {
            $data['description']['en'] = $data['en_description'];
        }
        if (request()->hasFile('image')) {
            if (Storage::exists("public/$offer->image")) {
                Storage::delete("public/$offer->image");
            }
            $data['image'] = request()->file('image')->storePublicly('offers/images', 'public');
        }
        $offer->update($data);

        return true;
    }

    public function delete($id, $force = null)
    {
        if ($force) {
            $offer = Offer::onlyTrashed()->findOrFail($id);
            if (Storage::exists("public/$offer->image"))
                Storage::delete("public/$offer->image");
            $offer->forceDelete();
        } else {
            $offer = Offer::where('id', $id)->delete();
        }
        return true;
    }

    public function restore($id)
    {
        $offer = Offer::withTrashed()->find($id);

        if ($offer && $offer->trashed()) {
            $offer->restore();
            return success();
        }
        throw new \Exception(__('messages.not_found'), 404);
    }
}
