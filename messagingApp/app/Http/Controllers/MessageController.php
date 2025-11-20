<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // Show the chat with selected user
    public function chat(User $user)
    {
        return view('messages.chat', compact('user'));
    }

    // Fetch messages via AJAX
    public function fetch(User $user)
{
    $messages = Message::where(function($q) use ($user) {
            $q->where('sender_id', Auth::id())->where('receiver_id', $user->id);
        })->orWhere(function($q) use ($user) {
            $q->where('sender_id', $user->id)->where('receiver_id', Auth::id());
        })
        ->orderBy('created_at', 'asc')
        ->get();

    // Mark received messages as seen
    Message::where('sender_id', $user->id)
        ->where('receiver_id', Auth::id())
        ->where('seen', false)
        ->update(['seen' => true]);

    return response()->json($messages);
}


    // Send a message via AJAX
    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string'
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        return response()->json($message);
    }

    // List all users for messages page
    public function index()
    {
        $users = User::where('id', '!=', Auth::id())->get();
        return view('messages.index', compact('users'));
    }
}
