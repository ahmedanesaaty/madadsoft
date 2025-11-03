<?php

namespace App\Http\Controllers\Trips;

use App\Http\Controllers\Controller;
use App\Models\Trips\Chat;
use App\Models\Trips\Message;
// use App\Models\Chat;
// use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// class ChatController extends Controller
// {
//     public function getChats()
//     {
//         $chats = Chat::where('sender_id', auth()->id())
//             ->orWhere('receiver_id', auth()->id())
//             ->with(['sender', 'receiver'])
//             ->withCount(['messages as unread_messages' => function ($query) {
//                 $query->whereNull('read_at')
//                     ->where('user_id', '!=', auth()->id());
//             }])
//             ->latest()
//             ->get();

//         return response()->json(['chats' => $chats]);
//     }

//     public function getMessages(Chat $chat)
//     {
//         if (!$this->canAccessChat($chat)) {
//             return response()->json(['message' => 'Unauthorized'], 403);
//         }

//         $messages = $chat->messages()
//             ->with('user')
//             ->latest()
//             ->paginate(50);

//         // Mark messages as read
//         $chat->messages()
//             ->where('user_id', '!=', auth()->id())
//             ->whereNull('read_at')
//             ->update(['read_at' => now()]);

//         return response()->json(['messages' => $messages]);
//     }

//     public function sendMessage(Request $request, Chat $chat)
//     {
//         if (!$this->canAccessChat($chat)) {
//             return response()->json(['message' => 'Unauthorized'], 403);
//         }

//         $request->validate([
//             'content' => 'required_without:media|string',
//             'media' => 'nullable|file|max:10240', // 10MB max
//         ]);

//         $messageData = [
//             'chat_id' => $chat->id,
//             'user_id' => auth()->id(),
//             'content' => $request->content,
//         ];

//         if ($request->hasFile('media')) {
//             $path = $request->file('media')->store('chat-media', 'public');
//             $messageData['media_url'] = $path;
//             $messageData['media_type'] = $request->file('media')->getMimeType();
//         }

//         $message = Message::create($messageData);

//         return response()->json(['message' => $message->load('user')]);
//     }

//     public function startChat(Request $request)
//     {
//         $request->validate([
//             'receiver_id' => 'required|exists:users,id',
//         ]);

//         $existingChat = Chat::where(function ($query) use ($request) {
//             $query->where('sender_id', auth()->id())
//                 ->where('receiver_id', $request->receiver_id);
//         })->orWhere(function ($query) use ($request) {
//             $query->where('sender_id', $request->receiver_id)
//                 ->where('receiver_id', auth()->id());
//         })->first();

//         if ($existingChat) {
//             return response()->json(['chat' => $existingChat]);
//         }

//         $chat = Chat::create([
//             'sender_id' => auth()->id(),
//             'receiver_id' => $request->receiver_id,
//         ]);

//         return response()->json(['chat' => $chat]);
//     }

//     private function canAccessChat(Chat $chat)
//     {
//         return $chat->sender_id === auth()->id() || $chat->receiver_id === auth()->id();
//     }
// }
