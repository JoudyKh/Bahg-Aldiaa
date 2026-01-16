<?php

namespace App\Services\General\ImageSlider;

use App\Models\Info;
use App\Models\User;
use App\Models\Section;
use App\Models\ImageSlider;
use App\Constants\Constants;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Http\Resources\SectionResource;
use App\Http\Requests\UpdateInfoRequest;
use Illuminate\Database\Eloquent\Collection;

class ImageSliderService
{
    public function getGrouped()
    {
        $imageSliders = ImageSlider::all();

        $grouped = $imageSliders->groupBy('type')->map(function (Collection $group) {
            return $group->pluck('file');
        });

        return $grouped;
    }
    public function group()
    {
        $imageSliders = ImageSlider::all();

        $grouped = $imageSliders->groupBy('type');

        return $grouped;
    }




}
