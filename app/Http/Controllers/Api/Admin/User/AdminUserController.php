<?php

namespace App\Http\Controllers\Api\Admin\User;
use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\Admin\UpdateAdminRequest;
use App\Http\Requests\Api\App\Auth\SignUpRequest;
use App\Http\Requests\Api\General\Auth\UpdateProfileRequest;
use App\Http\Resources\UserProductResource;
use App\Models\User;
use App\Services\Admin\User\UserService;
class AdminUserController extends Controller
{
    public function __construct(protected UserService $userService)
    {}
    /**  @OA\Get(
    *     path="/admin/home/users/count",
    *     summary="Get users count",
    *     tags={"Admin" , "Admin - Home"},
    *     security={{ "bearerAuth": {}, "accept": "application/json" }},
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *     ),
    *     @OA\Response(
    *         response=500,
    *         description="Internal Server Error"
    *     )
    * )
    */
    public function userCount()
    {
        $count = User::count('id');
        return success($count);
    }
        /**  @OA\Get(
    *     path="/admin/home/users/last",
    *     summary="Get last 5 users",
    *     tags={"Admin" , "Admin - Home"},
    *     security={{ "bearerAuth": {}, "accept": "application/json" }},
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *     ),
    *     @OA\Response(
    *         response=500,
    *         description="Internal Server Error"
    *     )
    * )
    */
    public function LastUsers()
    {
        $users = User::orderBy('created_at', 'desc')->take(5)->get();
        return success($users);
    }
    /**  @OA\Get(
    *     path="/admin/users",
    *     summary="Get all users",
    *     tags={"Admin" , "Admin - Users"},
    *     security={{ "bearerAuth": {}, "accept": "application/json" }},
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *     ),
    *     @OA\Response(
    *         response=500,
    *         description="Internal Server Error"
    *     )
    * )
    */
    public function index()
    {
        return success(UserProductResource::collection(User::with(['cartProducts', 'favorites', 'locations'])->role(Constants::USER_ROLE)->paginate(config('app.pagination_limit'))));
    }
     /**
     * @OA\Post(
     *      path="/admin/users",
     *      operationId="/admin/users/post",
     *      tags={"Admin", "Admin - Users"},
     *      summary="register a new user",
     *      description="register a new user with the provided information",
     *      security={{ "bearerAuth": {}, "accept": "application/json" }},
     *      @OA\RequestBody(
     *          required=true,
     *          description="User data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *              required={"username","first_name","last_name","phone_number", "email", "password"},
     *              @OA\Property(property="username", type="string", example="admin"),
     *              @OA\Property(property="first_name", type="string", example="john doe"),
     *              @OA\Property(property="last_name", type="string", example="john doe"),
     *              @OA\Property(property="email", type="string", format="email", example="johndoe@example.com"),
     *              @OA\Property(property="password", type="string", example="password"),
     *              @OA\Property(property="phone_number", type="string", example="123456789"),
     *              @OA\Property(
     *                     property="image",
     *                     type="string",
     *                     format="binary",
     *                     description="Image file to upload"
     *                 ),
     *          ),
     *     ),
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="User created successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="User created successfully"),
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation error",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="The given data was invalid."),
     *          )
     *      ),
     * )
     */
    public function store(SignUpRequest $request)
    {
        try{
            return success($this->userService->store($request));
        }catch (\Exception $e) {
            return error($e->getMessage(), null, $e->getCode());
        }
    }
    /**  @OA\Get(
    *     path="/admin/users/{id}",
    *     summary="get user",
    *     tags={"Admin" , "Admin - Users"},
    *     security={{ "bearerAuth": {}, "accept": "application/json" }},
    *     @OA\Parameter(
    *         name="id",
    *         in="path",
    *         required=true,
    *         @OA\Schema(type="integer")
    *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *     ),
    *     @OA\Response(
    *         response=500,
    *         description="Internal Server Error"
    *     )
    * )
    */
    public function show(User $user)
    {
        return success(UserProductResource::make($user));
    }
    /** @OA\Post(
        *       path="/admin/users/{id}",
        *       operationId="admin/updateProfile/user",
        *       tags={"Admin", "Admin - Users"},
        *       security={{ "bearerAuth": {} }},
        *       summary="Update user Profile data",
        *       description="Update user profile with the provided information",
        *     @OA\Parameter(
        *         name="id",
        *         in="path",
        *         required=true,
        *         @OA\Schema(type="integer")
        *     ),
        *     @OA\Parameter(
        *         name="_method",
        *         in="query",
        *         required=true,
        *         @OA\Schema(type="string", enum={"PUT"}, default="PUT")
        *     ),
        *       @OA\RequestBody(
        *           required=true,
        *           description="user data",
        *       @OA\MediaType(
        *               mediaType="multipart/form-data",
        *               @OA\Schema(
        *               @OA\Property(property="username", type="string", example="johndoe"),
        *               @OA\Property(property="first_name", type="string", example="john doe"),
        *               @OA\Property(property="last_name", type="string", example="john doe"),
        *               @OA\Property(property="email", type="string", format="email", example="johndoe@example.com"),
        *               @OA\Property(property="password", type="string", example="password"),
        *               @OA\Property(property="password_confirmation", type="string", example="password"),
        *               @OA\Property(property="old_password", type="string", example="password"),
        *               @OA\Property(property="phone_number", type="string", example="1234567890"),
        *               @OA\Property(
        *                      property="image",
        *                      type="string",
        *                      format="binary",
        *                      description="Image file to upload"
        *                  ),
        *           ),
        *    ),
        *       ),
        *       @OA\Response(
        *           response=201,
        *           description="Admin updated successfully",
        *           @OA\JsonContent(
        *               @OA\Property(property="message", type="string", example="User udpated successfully"),
        *           )
        *       ),
        *       @OA\Response(
        *           response=422,
        *           description="Validation error",
        *           @OA\JsonContent(
        *               @OA\Property(property="message", type="string", example="The given data was invalid."),
        *           )
        *       ),
        *  )
        */
    public function update(UpdateAdminRequest $request, User $user)
    {
        try{
            return success($this->userService->update($user, $request));
        }catch (\Exception $e) {
            return error($e->getMessage(), null, $e->getCode());
        }
    }
    /**  @OA\Delete(
    *     path="/admin/users/{id}",
    *     summary="delete user",
    *     tags={"Admin" , "Admin - Users"},
    *     security={{ "bearerAuth": {}, "accept": "application/json" }},
    *     @OA\Parameter(
    *         name="id",
    *         in="path",
    *         required=true,
    *         @OA\Schema(type="integer")
    *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *     ),
    *     @OA\Response(
    *         response=500,
    *         description="Internal Server Error"
    *     )
    * )
    */
    public function destroy(User $user)
    {
        $user->deleteOrFail();
        return success();
    }
}