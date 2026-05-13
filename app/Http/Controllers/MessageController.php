<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\DealRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    
public function index($dealId)
{
    $userId = auth()->id();

    $messages = Message::where('deal_request_id', $dealId)
        ->where(function ($q) use ($userId) {
            $q->where('sender_id', $userId)
              ->orWhere('receiver_id', $userId);
        })
        ->orderBy('created_at', 'asc')
        ->get();

    return response()->json($messages);
}
    // Send a message
    public function store(Request $request)
    {
        $request->validate([
            'deal_request_id' => 'required|exists:deal_requests,id',
            'receiver_id'     => 'required|exists:users,id',
            'body'            => 'required|string|max:1000',
        ]);

        $message = Message::create([
            'deal_request_id' => $request->deal_request_id,
            'sender_id'       => Auth::id(),
            'receiver_id'     => $request->receiver_id,
            'body'            => $request->body,
        ]);

        return response()->json($message->load('sender:id,name'), 201);
    }

    // Unread message count
    public function unreadCount()
    {
        $count = Message::where('receiver_id', Auth::id())
            ->where('read', false)
            ->count();

        return response()->json(['count' => $count]);
    }
}