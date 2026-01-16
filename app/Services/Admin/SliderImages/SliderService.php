<?php

namespace App\Services\Admin\SliderImages;
use App\Http\Requests\Api\Admin\Info\StoreSliderRequest;
use App\Http\Requests\Api\Admin\Info\UpdateSliderRequest;
use App\Models\ImageSlider;
use Illuminate\Support\Facades\Storage;

class SliderService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function store(StoreSliderRequest $request)
    {
        $data = $request->validated();
        $data['file'] = $request->file('file')->storePublicly('slider/images', 'public');
        $imageSlider = ImageSlider::create([
            'file' => $data['file'],
            'type' =>  $data['type'],
        ]);
        return $imageSlider;
    }
    public function update(UpdateSliderRequest $request, ImageSlider $imageSlider)
    {
        $data = $request->validated();
        if (Storage::exists("public/$imageSlider->file")) {
            Storage::delete("public/$imageSlider->file");
        }
        $data['file'] = $request->file('file')->storePublicly('slider/images', 'public');
        $imageSlider->update($data);
        $imageSlider = ImageSlider::find($imageSlider->id);
        return $imageSlider;
    }
}
