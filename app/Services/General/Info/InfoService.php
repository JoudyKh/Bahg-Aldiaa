<?php

namespace App\Services\General\Info;

use App\Models\Info;
use App\Models\User;
use App\Models\Section;
use App\Constants\Constants;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Http\Resources\SectionResource;
use App\Http\Requests\UpdateInfoRequest;
use App\Services\General\ImageSlider\ImageSliderService;

class InfoService
{
    public function __construct(protected ImageSliderService $imageSliderService){}
    public function getAll()
    {
        $local = App::getLocale();
        $isAdmin = Auth::user()?->hasRole(Constants::ADMIN_ROLE);
        $cacheKey = ($isAdmin ? 'admin' : 'app') . 'info.' . ((request()->header('locale') ?? 'all'));
        return Cache::rememberForever($cacheKey, function () use ($local, $isAdmin) {
            $data = Info::get();
            $formattedResponse = [];
            foreach ($data as $d) {
                $value = $d->value;
                if (in_array($d->super_key . '-' . $d->key, Info::$translatableKeys)) {
                    if ($isAdmin) {
                        $value = $d->value;
                    } else {
                        $value = $d->value[$local];
                    }
                }
                $formattedResponse[$d->super_key][$d->key] = $value;

                $sliders =  $this->imageSliderService->getGrouped() ;

                foreach($sliders as $key => $images)
                {
                    $formattedResponse[$key]['slider_images'] = $images ;
                }

            }
            return $formattedResponse;
        });
    }




}
