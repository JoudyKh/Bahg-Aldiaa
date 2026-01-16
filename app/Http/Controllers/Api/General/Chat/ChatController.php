<?php

namespace App\Http\Controllers\Api\General\Chat;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\General\Chat\CreateChatRequest;
use App\Models\Message;
use App\Models\User;
use App\Services\General\Chat\ChatService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(protected ChatService $chatService)
    {
    }

    /**
     * @OA\Get(
     *     path="/admin/chat/users",
     *     tags={"Admin", "Admin - Chat"},
     *     summary="get all chats",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      description="all chats",
     *      @OA\Response(
     *         response=200,
     *         description=""
     *     ),
     *     @OA\Response(
     *          response=400,
     *          description="Invalid request parameters"
     *      ),
     *       @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid.")
     *         )
     *     )
     * )
     * @OA\Get(
     *     path="/admin/chat/users/last",
     *     tags={"Admin", "Admin - Chat"},
     *     summary="get all last 5 chats",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      description="all chats",
     *      @OA\Response(
     *         response=200,
     *         description=""
     *     ),
     *     @OA\Response(
     *          response=400,
     *          description="Invalid request parameters"
     *      ),
     *       @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid.")
     *         )
     *     )
     * )
     */
    public function index($last = null)
    {
        try {
            return success($this->chatService->index($last));
        } catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/chat/users/admin/messages",
     *     tags={"App", "App - Chat"},
     *     summary="post message",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(ref="#/components/schemas/CreateChatRequest") ,
     *         )
     *      ),
     *      @OA\Response(
     *         response=201,
     *         description="message posted successfully"
     *     ),
     *     @OA\Response(
     *          response=400,
     *          description="Invalid request parameters"
     *      ),
     *       @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid.")
     *         )
     *     ))
     * @OA\Post(
     *     path="/admin/chat/users/{userId}/messages",
     *     tags={"Admin", "Admin - Chat"},
     *     summary="post message",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      description="send a message",
     *      @OA\Parameter(
     *           name="userId",
     *           in="path",
     *           description="the id of reciever user ",
     *       ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(ref="#/components/schemas/CreateChatRequest") ,
     *         )
     *      ),
     *      @OA\Response(
     *         response=201,
     *         description="message posted successfully"
     *     ),
     *     @OA\Response(
     *          response=400,
     *          description="Invalid request parameters"
     *      ),
     *       @OA\Response(
     *        response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid.")
     *         )
     *     )
     * )
     */
    public function store(CreateChatRequest $request, $user)
    {
        try {
            return success($this->chatService->store($request, $user), 201);
        } catch (\Throwable $th) {
            return $th ;
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }

    /**
     * @OA\Get(
     *     path="/chat/users/admin/messages",
     *     tags={"App", "App - Chat"},
     *     summary="get chat ",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      description="get all chat with admin",
     *     @OA\Response(
     *          response=400,
     *          description="Invalid request parameters"
     *      ),
     *       @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid.")
     *         )
     *     )
     * )
     * @OA\Get(
     *     path="/admin/chat/users/{userId}/messages",
     *     tags={"Admin", "Admin - Chat"},
     *     summary="show one chat with user",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      description="get one chat with user",
     *      @OA\Parameter(
     *            name="userId",
     *            in="path",
     *            description="the id of user to get his chat ",
     *        ),
     *     @OA\Response(
     *          response=400,
     *          description="Invalid request parameters"
     *      ),
     *       @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid.")
     *         )
     *     )
     * )
     */
    public function userMessages($user)
    {
        try {
            return success($this->chatService->userMessages($user == 'admin' ? null : $user));
        } catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], $th->getCode());
        }
    }

    /**
     * @OA\Delete(
     *     path="/admin/chat/users/{userId}/messages/{messageId}",
     *     tags={"Admin", "Admin - Chat"},
     *     summary="delete message",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      description="delete a message",
     *           @OA\Parameter(
     *             name="userId",
     *             in="path",
     *             description="the id of user to delete the message in his chat ",
     *         ),
     *            @OA\Parameter(
     *              name="messageId",
     *              in="path",
     *              description="the id of message to delete  ",
     *          ),
     *     @OA\Response(
     *          response=400,
     *          description="Invalid request parameters"
     *      ),
     *       @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid.")
     *         )
     *     )
     * )
     */
    public function delete(User $user, Message $message)
    {
        try {
            $this->chatService->delete($user, $message);
            return success();
        } catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }

    /**
     * @OA\Delete(
     *     path="/admin/chat/users/{userId}",
     *     tags={"Admin", "Admin - Chat"},
     *     summary="delete message",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      description="delete a message",
     *      @OA\Parameter(
     *              name="userId",
     *              in="path",
     *              description="the id of user to delete  his full chat ",
     *          ),
     *     @OA\Response(
     *          response=400,
     *          description="Invalid request parameters"
     *      ),
     *       @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid.")
     *         )
     *     )
     * )
     */
    public function deleteUserChat(User $user)
    {
        try {
            $this->chatService->deleteUserChat($user);
            return success();
        } catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }


}
