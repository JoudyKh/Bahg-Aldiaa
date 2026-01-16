<?php

namespace App\Services\General\Offer;

use App\Constants\Constants;
use App\Models\Offer;
use App\Http\Resources\OfferResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfferService
{
    protected $isAdmin;

    public function __construct()
    {
        $this->isAdmin = Auth::user()?->hasRole(Constants::ADMIN_ROLE);
    }

    public function getAll(Request $request)
    {
        $offers = Offer::orderByDesc($request->trash && $this->isAdmin ? 'deleted_at' : 'created_at');

        if ($request->trash && $this->isAdmin) {
            $offers->onlyTrashed();
        }
        $offers = $offers->paginate(config('app.pagination_limit'));
        return OfferResource::collection($offers);
    }

}
