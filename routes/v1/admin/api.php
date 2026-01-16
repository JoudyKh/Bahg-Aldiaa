<?php

use App\Constants\Constants;
use App\Http\Controllers\Api\Admin\ImageSlider\AdminImageSliderController;
use App\Http\Controllers\Api\Admin\User\AdminUserController;
use App\Http\Controllers\Api\App\Order\OrderController;
use App\Http\Controllers\Api\General\Chat\ChatController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\Admin\AdminController;
use App\Http\Controllers\Api\General\Auth\AuthController;
use App\Http\Controllers\Api\General\Info\InfoController;
use App\Http\Controllers\Api\General\Offer\OfferController;
use App\Http\Controllers\Api\General\Branch\BranchController;
use App\Http\Controllers\Api\General\Product\ProductController;
use App\Http\Controllers\Api\General\Section\SectionController;
use App\Http\Controllers\Api\General\ImageSlider\ImageSliderController;
use App\Http\Controllers\Api\Admin\Order\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\Info\InfoController as AdminInfoController;
use App\Http\Controllers\Api\Admin\ContactMessage\ContactMessageController;
use App\Http\Controllers\Api\Admin\Offer\OfferController as AdminOfferController;
use App\Http\Controllers\Api\Admin\Branch\BranchController as AdminBranchController;
use App\Http\Controllers\Api\Admin\Product\ProductController as AdminProductController;
use App\Http\Controllers\Api\Admin\Section\SectionController as AdminSectionController;

/** @Auth */
Route::post('login', [AuthController::class, 'login'])->name('admin.login');//
Route::post('reset-password', [AuthController::class, 'resetPassword']);//
Route::post('send/verification-code', [AuthController::class, 'sendVerificationCode']);//
Route::post('check/verification-code', [AuthController::class, 'checkVerificationCode']);//

Route::group(['middleware' => ['auth:api', 'last.active', 'ability:' . Constants::ADMIN_ROLE]], function () {

    /** @Auth */
    Route::post('logout', [AuthController::class, 'logout']);//
    Route::get('/check/auth', [AuthController::class, 'authCheck']);//
    Route::get('profile', [AuthController::class, 'profile']);//
    Route::put('change-password', [AuthController::class, 'changePassword']);//
    Route::put('profile/update', [AuthController::class, 'updateProfile']);//


    Route::prefix('contact-messages')->group(function () {
        Route::get('/', [ContactMessageController::class, 'index']);//
        Route::delete('{contactMessage}/{force?}', [ContactMessageController::class, 'delete']);//
        Route::patch('{contactMessage}/restore', [ContactMessageController::class, 'restore']);//
    });

    Route::prefix('offers')->group(function () {//
        Route::get('/', [OfferController::class, 'index']);//
        Route::get('/{offer}', [OfferController::class, 'show']);//
        Route::post('/', [AdminOfferController::class, 'store']);//
        Route::put('/{offer}', [AdminOfferController::class, 'update']);//
        Route::delete('/{id}/{force?}', [AdminOfferController::class, 'delete']);//
        Route::get('/{id}/restore', [AdminOfferController::class, 'restore']);
    });

    Route::prefix('branches')->group(function () {
        Route::get('/', [BranchController::class, 'index']);
        Route::get('/{branch}', [BranchController::class, 'show']);
        Route::post('/', [AdminBranchController::class, 'store']);
        Route::put('/{branch}', [AdminBranchController::class, 'update']);
        Route::delete('/{id}/{force?}', [AdminBranchController::class, 'delete']);//
        Route::get('/{id}/restore', [AdminBranchController::class, 'restore']);
    });

    Route::prefix('sections')->group(function () {
        /**
         * parent_id options :
         * empty for all section at the top layer
         * section id to get its sub sections .
         */
        Route::get('/{parentSection?}', [SectionController::class, 'index']);//
        Route::get('/detail/{section}', [SectionController::class, 'show']);//
        Route::get('/count/all', [AdminSectionController::class, 'sectionCount']);//
        Route::get('sub-section/count/all', [AdminSectionController::class, 'subCount']);//
        Route::post('/{parentSection?}/{type?}', [AdminSectionController::class, 'store']);//
        Route::put('/{section}', [AdminSectionController::class, 'update']);//
        Route::delete('/{id}/{force?}', [AdminSectionController::class, 'delete']);//
        Route::get('/{id}/restore', [AdminSectionController::class, 'restore']);


    });

    Route::prefix('/{parentSection}/products')->group(function () {
        Route::get('/', [ProductController::class, 'index']);//
        Route::get('/{product}', [ProductController::class, 'show']);//
        Route::get('/most/ordered/products', [ProductController::class, 'getMostOrdered']);//
        Route::post('/', [AdminProductController::class, 'store']);//
        Route::put('/{product}', [AdminProductController::class, 'update']);//
        Route::delete('/{id}/{force?}', [AdminProductController::class, 'delete']);//
        Route::get('/{id}/restore', [AdminProductController::class, 'restore']);//
    });
    // Route::get('/products/count', [AdminProductController::class, '']);

    Route::prefix('admins')->group(function () {
        Route::get('/', [AdminController::class, 'index']);
        Route::get('/{admin}', [AdminController::class, 'show']);
        Route::post('/', [AdminController::class, 'store']);
        Route::put('/{admin}', [AdminController::class, 'update']);
        Route::delete('/{admin}/{force?}', [AdminController::class, 'delete'])->withTrashed();
    });

    Route::prefix('infos')->group(function () {
        Route::get('/', [InfoController::class, 'index']);//
        Route::post('/update', [AdminInfoController::class, 'update']);//
        Route::prefix('/image-slider')->group(function() {
            Route::get('/' , [ImageSliderController::class , 'index']) ;
            Route::get('/types' , [AdminImageSliderController::class , 'getTypes']) ;
            Route::post('/' , [AdminImageSliderController::class , 'store']) ;
            Route::put('/{imageSlider}' , [AdminImageSliderController::class , 'update']) ;
            Route::delete('/{imageSlider}' , [AdminImageSliderController::class , 'destroy']) ;

        });
    });

    Route::prefix('/home')->group(function () {
        Route::get('/users/count', [AdminUserController::class, 'userCount']);
        Route::get('/users/last', [AdminUserController::class, 'LastUsers']);
        Route::get('/count', [AdminProductController::class, 'productCount']);
    });

    Route::prefix('/users')->group(function(){
        Route::get('/', [AdminUserController::class, 'index']);
        Route::post('/', [AdminUserController::class, 'store']);
        Route::get('/{user}', [AdminUserController::class, 'show']);
        Route::put('/{user}', [AdminUserController::class, 'update']);
        Route::delete('/{user}', [AdminUserController::class, 'destroy']);
    });

    Route::prefix('/orders')->group(function(){
        Route::get('/', [AdminOrderController::class, 'index']);
        Route::get('/{userOrder}', [AdminOrderController::class, 'show']);
        Route::put('/{userOrder}/{status}', [AdminOrderController::class, 'update']);
        Route::delete('/{userOrder}', [AdminOrderController::class, 'destroy']);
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
        Route::get('/users/{last?}', [ChatController::class, 'index']);
        Route::delete('/users/{user}', [ChatController::class, 'deleteUserChat']);
        Route::get('/users/{user}/messages', [ChatController::class, 'userMessages']);
        Route::post('/users/{user}/messages', [ChatController::class, 'store']);
        Route::delete('/users/{user}/messages/{message}', [ChatController::class, 'delete']);
    });
});

