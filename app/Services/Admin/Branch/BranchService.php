<?php

namespace App\Services\Admin\Branch;

use App\Models\Offer;
use App\Models\Branch;
use App\Http\Resources\OfferResource;
use App\Http\Resources\BranchResource;
use Illuminate\Support\Facades\Storage;
use App\Services\Admin\Employee\EmployeeService;
use App\Http\Requests\Api\Admin\Branch\CreateBranchRequest;
use App\Http\Requests\Api\Admin\Branch\UpdateBranchRequest;

class BranchService
{
    public function __construct(protected EmployeeService $employeeService)
    {}
    public function storeBranch(CreateBranchRequest $request)
    {
        $data = $request->validated();
        
        $data['video'] = $request->file('video')->storePublicly('branches/videos' , 'public') ;
        
        $branch = Branch::create([
            'video' => $data['video'] ,
            'is_special' => $data['is_special'] ,
            'name' => [
                'ar' => $data['ar_name'],
                'en' => $data['en_name']
            ],
            'description' => [
                'ar' => $data['ar_description'],
                'en' => $data['en_description']
            ],
            'location' => [
                'ar' => $data['ar_location'],
                'en' => $data['en_location']
            ],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);
        foreach ($data['images'] as $image) {
            $imagepath = $image->storePublicly('branches/images', 'public');
            $branch->images()->create(['url' => $imagepath]);
        }
        $this->employeeService->store($branch ,$data['employees']);
        return BranchResource::make($branch);
    }

    public function UpdateBranch(UpdateBranchRequest $request, Branch $branch)
    {
        $data = $request->validated();
        if($request->hasFile('video'))
        {
            if (Storage::exists("public/$branch->video")) {
                Storage::delete("public/$branch->video");
            }
            $data['video'] = $request->file('video')->storePublicly('branches/videos' , 'public') ;
        }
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
        if (isset($data['ar_location'])) {
            $data['location']['ar'] = $data['ar_location'];
        }
        if (isset($data['en_location'])) {
            $data['location']['en'] = $data['en_location'];
        }
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePath = $image->storePublicly('branches/images', 'public');
                $branch->images()->create(['url' => $imagePath]);
            }
        }
        if (isset($data['delete_images'])) {
            if(count($branch->images) <= 1)
                throw new \Exception(__('messages.can_not_delete_image'), 422); 
            $deleteImagesArray = explode(',', $data['delete_images'][0]);
            $imagesToDelete = $branch->images()->whereIn('id', $deleteImagesArray)->get();
            foreach ($imagesToDelete as $image) {
                Storage::delete("public/$image->url");
                $branch->images()->where('id', $image->id)->delete();
            }
        }
        $branch->update($data);
        if(isset($data['employees']))
            $this->employeeService->store($branch, $data['employees']);
        if(isset($data['delete_employees']))
          $this->employeeService->delete($data['delete_employees']);
        $branch = Branch::find($branch->id);

        return BranchResource::make($branch);
    }
    public function delete( $id, $force = null)
    {
        if ($force) {
            $branch = Branch::onlyTrashed()->findOrFail($id);
            foreach($branch->images as $image){
                if(Storage::exists("public/$image->url"))
                    Storage::delete("public/$image->url");
            }
            $branch->forceDelete();
        } else {
            $branch = Branch::where('id', $id)->delete();
        }
        return true;
    }
    public function restore($id)
    {
        $branch = Branch::withTrashed()->find($id);

        if ($branch && $branch->trashed()) {
            $branch->restore();
            return true;
        }
        throw new \Exception(__('messages.not_found'), 404); 
    }
}
