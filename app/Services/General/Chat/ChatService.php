<?php

namespace App\Services\General\Chat;

use App\Constants\Constants;
use App\Http\Requests\Api\General\Chat\CreateChatRequest;
use App\Http\Resources\ChatResource;
use App\Http\Resources\MessageResource;
use App\Models\Message;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ChatService
{
    private $user;

    public function __construct(Request $request)
    {
        $this->user = auth('sanctum')->user();
    }

    public function index($last = null)
    {
        $isAdmin = $this->user->hasRole(['admin']);
        $authUserId = $this->user->id;
        $usersQuery = User::select('users.*')
            ->where(function ($q) {
                $q->whereHas('sentMessage')
                    ->orWhereHas('receivedMessage');
            })
            ->selectSub(function ($query) use ($authUserId, $isAdmin) {
                $query->select('created_at')
                    ->from('messages')
                    ->where(function ($q) use ($isAdmin) {
                        $q->whereColumn('users.id', 'messages.sender_id')
                            ->where('messages.receiver_id', $isAdmin ? null : request()->user()->id);
                    })
                    ->orWhere(function ($q) use ($isAdmin) {
                        $q->whereColumn('users.id', 'messages.receiver_id')
                            ->where('messages.sender_id', $isAdmin ? null : request()->user()->id);
                    })
                    ->orderByDesc('created_at')
                    ->limit(1);
            }, 'last_message_time')
            ->selectSub(function ($query) use ($authUserId, $isAdmin) {
                $query->select('content')
                    ->from('messages')
                    ->where(function ($q) use ($isAdmin) {
                        $q->whereColumn('users.id', 'messages.sender_id')
                            ->where('messages.receiver_id', $isAdmin ? null : request()->user()->id);
                    })
                    ->orWhere(function ($q) use ($isAdmin) {
                        $q->whereColumn('users.id', 'messages.receiver_id')
                            ->where('messages.sender_id', $isAdmin ? null : request()->user()->id);
                    })
                    ->orderByDesc('created_at')
                    ->limit(1);
            }, 'last_message_content')
            ->orderByDesc('last_message_time')
            ->where('users.id', '!=', $authUserId);

        if ($last) {
            $users = $usersQuery->paginate(5);
        } else {
            $users = $usersQuery->paginate(5);
        }


        return $users;
    }


    public function store(Request $request, $user)
    {
        $isAdminSender = $this->user->hasRole(['admin']);
        $isAdminReceiver = $user === 'admin';
        if ($user !== 'admin' && !is_numeric($user)) {
            throw new \Exception(__('messages.invalid user param in path '), 422);
        }
        if (!$isAdminReceiver) {
            $user = User::find($user);
        }
        $newMessage = Message::create([
            'sender_id' => $isAdminSender ? null : $this->user->id,
            'receiver_id' => $isAdminReceiver ? null : $user?->id,
            'content' => $request->input('content')
        ]);
        //todo uncomment these if we need f firebase notifications
//        $fcmTokens = User::find($user->id)->fcmTokens()->pluck('fcm_token')->toArray();
//        Larafirebase::withTitle($this->user->name)
//            ->withBody($newMessage->content)
//            ->withSound('default')
//            ->withClickAction('FLUTTER_NOTIFICATION_CLICK')
//            ->withPriority('high')
//            ->withAdditionalData(
//                [
//                    'user' => $this->user->id,
//                    'username' => $this->user->name,
//                    'image' => $this->user->image,
//                    'content' => $newMessage->content,
//                    'created_at' => $newMessage->created_at,
//                    'message_id' => $newMessage->id,
//                    'notifiable' => $user->settings->new_messages_notify,
//                ]
//            )
//            ->sendNotification($fcmTokens);

        $description = [
            'ar' => substr($newMessage->content, 0, 50) . ((strlen($newMessage->content) > 50) ? ' ...' : ''),
            'en' => substr($newMessage->content, 0, 50) . ((strlen($newMessage->content) > 50) ? ' ...' : ''),
        ];
        $title = [
            'ar' => __('notifications.new_message_title', ['name' => $this->user->name], 'ar'),
            'en' => __('notifications.new_message_title', ['name' => $this->user->name], 'en'),
        ];
        pushNotification(
            $title,
            $description,
            Constants::NEW_MESSAGE_NOTIFICATION_TYPE,
            Constants::NEW_MESSAGE_NOTIFICATION_STATE,
            $isAdminReceiver ? null : $user,
            $isAdminSender ? null : class_basename($this->user),
            $isAdminSender ? null : $this->user->id,
        );

        $this->user->notifications()->where('model_id', $isAdminReceiver ? null : $user->id)
            ->where('state', Constants::NEW_MESSAGE_NOTIFICATION_STATE)
            ->delete();
        return $newMessage;
    }

    /**
     * @throws \Exception
     */
    public function userMessages($userId)
    {
        $isAdmin = $this->user->hasRole(['admin']);
        if ($userId && !is_numeric($userId)) {
            throw new \Exception(__('messages.invalid user param in path '), 422);
        }
        //todo uncomment the lines below when using firebase .
        $messages = Message::where(function ($query) use ($userId, $isAdmin) {
            $query->where('sender_id', $isAdmin ? null : $this->user->id)
                ->where('receiver_id', $userId);
        })->orWhere(function ($query) use ($userId, $isAdmin) {
            $query->where('sender_id', $userId)
                ->where('receiver_id', $isAdmin ? null : $this->user->id);
        })->orderBy('id', 'desc')->paginate(5);

        $messages->getCollection()->transform(function ($message) use ($isAdmin) {
            $message->is_sent_by_auth_user =($isAdmin&&!$message->sender_id)|| $message->sender_id == $this->user->id;
            return $message;
        });
//        $lastReceivedMessage = Message::where('receiver_id', $this->user->id)->where('sender_id', $userId)
//            ->orderBy('id', 'DESC')->first();
//        if ($lastReceivedMessage && !$lastReceivedMessage->read_at) {
//            $senderUser = User::find($userId);
//            $fcmTokens = $senderUser->fcmTokens()->pluck('fcm_token')->toArray();
//            Larafirebase::withTitle('message read event')
//                ->withBody('message read event')
//                ->withSound('default')
//                ->withClickAction('FLUTTER_NOTIFICATION_CLICK')
//                ->withPriority('high')
//                ->withAdditionalData(
//                    [
//                        'user_id' => $this->user->id,
//                    ]
//                )
//                ->sendNotification($fcmTokens);
//        }
        Message::where('receiver_id', $isAdmin ? null : $this->user->id)
            ->where('sender_id', $isAdmin ? null : $userId)
            ->whereNull('read_at')
            ->update(['read_at' => Carbon::now()]);
        $this->user->notifications()->where('model_id', $userId)
            ->where('state', Constants::NEW_MESSAGE_NOTIFICATION_STATE)
            ->delete();

        return $messages;
    }

    public function delete(User $user, Message $message)
    {
        //todo uncomment the lines below when using firebase .
        if ($this->user->id == $message->sender_id) {
            $receiverUser = $message->receiver;
//            $fcmTokens = $receiverUser->fcmTokens()->pluck('fcm_token')->toArray();
        } else {
            $senderUser = $message->sender;
//            $fcmTokens = $senderUser->fcmTokens()->pluck('fcm_token')->toArray();
        }

//        Larafirebase::withTitle('message deletion event')
//            ->withBody('message deletion event')
//            ->withSound('default')
//            ->withClickAction('FLUTTER_NOTIFICATION_CLICK')
//            ->withPriority('high')
//            ->withAdditionalData(
//                [
//                    'message_id' => $message->id,
//                    'user_id' => $user->id,
//                ]
//            )
//            ->sendNotification($fcmTokens);

        return $message->delete();
    }


    public function deleteUserChat(User $user)
    {
        //todo uncomment the lines below when using firebase .

        Message::where(function ($q) use ($user) {
            $q->where('sender_id', $user->id)
                ->orWhere('receiver_id', $user->id);
        })->where(function ($q) {
            $q->where('sender_id', $this->user->id)
                ->orWhere('receiver_id', $this->user->id);
        })->delete();
//        $fcmTokens = User::find($user->id)->fcmTokens()->pluck('fcm_token')->toArray();
//
//        Larafirebase::withTitle('chat deletion event')
//            ->withBody('chat deletion event')
//            ->withSound('default')
//            ->withClickAction('FLUTTER_NOTIFICATION_CLICK')
//            ->withPriority('high')
//            ->withAdditionalData(
//                [
//                    'user_id' => $this->user->id,
//                ]
//            )
//            ->sendNotification($fcmTokens);
        return true;
    }
}
