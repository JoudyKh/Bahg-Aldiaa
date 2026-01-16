<?php

namespace App\Services\Admin\User;

use App\Constants\Constants;
use App\Http\Requests\Api\Admin\Admin\UpdateAdminRequest;
use App\Http\Requests\Api\General\Auth\UpdateProfileRequest;
use App\Http\Resources\UserProductResource;
use App\Models\User;
use App\Models\UserImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\UserFcmToken;

class UserService
{

    public function store(FormRequest $request, $role = Constants::USER_ROLE)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        $user->assignRole($role);
        $this->handleUserImage($user, $request);
        if ($request->fcm_token) {
            $this->handleFcmToken($user, $request->fcm_token);
        }
        return UserProductResource::make($user);
    }

    public function update(User $user, UpdateAdminRequest $request)
    {
        $data = $request->validated();
        return DB::transaction(function () use (&$user, $data) {
            $user->update($data);
            if (request()->hasFile('image')) {
                $oldImage = $user->images()->first()?->pluck('image');
                $newImagePath = request()->file('image')->storePublicly('teachers', 'public');
                $user->images()->first()->update(['image' => $newImagePath]);

                DB::afterCommit(function () use ($oldImage) {
                    if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                        Storage::disk('public')->delete($oldImage);
                    }
                });
            }

            return UserProductResource::make($user);
        });
    }
    public function handleUserImage(?User &$user, FormRequest &$request): void
    {
        if ($request->hasFile('image')) {
            $user->images()->updateOrCreate(
                ['user_id' => $user->id], // Search criteria
                ['image' => $request->file('image')->storePublicly('users/images', 'public')] // Values to update or create
            );
        } elseif ($request->has('image') && $request->image === null) {
            $image = $user->images()->first();
            if ($image && Storage::exists('public/' . $image->image)) {
                Storage::delete('public/' . $image->image);
            }
            $user->images()->delete();
        }
    }
    public function handleFcmToken($user, $fcmToken)
    {
        //check if the fcm token stored in guest mode to link it with the user .
        $existingFcmToken = UserFcmToken::where('fcm_token', $fcmToken)->first();
        if ($existingFcmToken) {
            return  $existingFcmToken->update([
                'token_id' => $user->tokens()->orderBy('id', 'DESC')->first()->id,
                'user_id' => $user->id,
            ]);
        }
        return  $user->fcmTokens()->firstOrCreate(
            [
                'fcm_token' => $fcmToken,
                'token_id' => $user->tokens()->orderBy('id', 'DESC')->first()->id
            ]
        );
    }
    public function delete(User $user, $force = false): ?bool
    {
        if ($force) {
            return $user->forceDelete();
        }
        return $user->delete();
    }
}
