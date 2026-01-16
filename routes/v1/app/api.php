<?php

use App\Http\Controllers\Api\App\Favorite\FavoriteController;
use App\Http\Controllers\Api\App\Location\LocationController;
use App\Http\Controllers\Api\App\Order\OrderController;
use App\Http\Controllers\Api\General\Chat\ChatController;
use App\Http\Controllers\Api\General\ImageSlider\ImageSliderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\App\Cart\CartItemController;
use App\Http\Controllers\Api\General\Auth\AuthController;
use App\Http\Controllers\Api\General\Info\HomeController;
use App\Http\Controllers\Api\General\Info\InfoController;
use App\Http\Controllers\Api\General\Offer\OfferController;
use App\Http\Controllers\Api\General\Branch\BranchController;
use App\Http\Controllers\Api\General\Product\ProductController;
use App\Http\Controllers\Api\General\Section\SectionController;
use App\Http\Controllers\Api\App\Auth\AuthController as AppAuthController;
use App\Http\Controllers\Api\App\ContactMessage\ContactMessageController;
use App\Http\Controllers\Api\General\PurchaseCode\PurchaseCodeController;

/** @Auth */
Route::post('login', [AuthController::class, 'login'])->name('user.login');//
Route::post('register', [AppAuthController::class, 'register'])->name('user.register');//
Route::post('reset-password', [AuthController::class, 'resetPassword']);//
Route::post('send/verification-code', [AuthController::class, 'sendVerificationCode']);//
Route::post('check/verification-code', [AuthController::class, 'checkVerificationCode']);//


Route::prefix('sections')->group(function () {
    /**
     * parent_id options :
     * empty for all section at the top layer .
     * section id to get its sub sections .
     */
    Route::get('/{parentSection?}', [SectionController::class, 'index']);//
    Route::get('/detail/{section}', [SectionController::class, 'show']);//
});
Route::prefix('/{parentSection}/products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);//
    Route::get('/{product}', [ProductController::class, 'show']);//
    Route::get('/most/ordered/products', [ProductController::class, 'getMostOrdered']);//
});
Route::group(['middleware' => ['auth:api', 'last.active']], function () {
    /** @Auth */
    Route::post('logout', [AuthController::class, 'logout']);//
    Route::get('/check/auth', [AuthController::class, 'authCheck']);//
    Route::get('profile', [AuthController::class, 'profile']);//
    Route::put('change-password', [AuthController::class, 'changePassword']);//
    Route::put('profile/update', [AuthController::class, 'updateProfile']);//

    Route::prefix('/cart/items')->group(function () {
        Route::get('/', [CartItemController::class, 'index']);
        Route::post('/', [CartItemController::class, 'store']);
        Route::put('/update', [CartItemController::class, 'update']);
        Route::delete('/{item}', [CartItemController::class, 'delete']);
    });

    Route::prefix('/favorites')->group(function () {
        Route::get('/', [FavoriteController::class, 'index']);
        Route::get('/{product}', [FavoriteController::class, 'store']);
        Route::delete('/{product}', [FavoriteController::class, 'destroy']);
    });

    Route::prefix('/orders')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::post('/', [OrderController::class, 'store']);
        Route::get('/{userOrder}', [OrderController::class, 'show']);
        Route::delete('/{userOrder}', [OrderController::class, 'destroy']);
    });

//    Route::prefix('/chats')->group(function(){
//        Route::get('/', [ChatController::class, 'index']);
//        Route::get('/{id}', [ChatController::class, 'show']);
//        Route::post('/', [ChatController::class, 'store']);
//        Route::delete('/{message}', [ChatController::class, 'destroy']);
//        Route::delete('/{id}/chat', [ChatController::class, 'delete']);
//    });

    /**@chatSystem */
    Route::prefix('chat')->group(function () {
//        Route::get('/users', [ChatController::class, 'index']);
        //pass the {user} as admin to send the message to one chat that can controlled by all admins .
        Route::get('/users/{user}/messages', [ChatController::class, 'userMessages']);
        Route::post('/users/{user}/messages', [ChatController::class, 'store']);
    });

    /**@userLocations */
    Route::prefix('/locations')->group(function () {
        Route::get('/', [LocationController::class, 'index']);
        Route::post('/', [LocationController::class, 'store']);
        Route::delete('/{userLocation}', [LocationController::class, 'destroy']);
    });

});

/**@Guest */
Route::post('/contact-messages', [ContactMessageController::class, 'store']);//
Route::get('/offers', [OfferController::class, 'index']);//

Route::prefix('branches')->group(function () {
    Route::get('/', [BranchController::class, 'index']);
    Route::get('/{branch}', [BranchController::class, 'show']);

});

Route::prefix('infos')->group(function () {
    Route::get('/', [InfoController::class, 'index']);//
    Route::get('/image-slider', [ImageSliderController::class, 'index']);//

});
// Route::get('/home' , [HomeController::class , 'index']);
