<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $conversations = auth()->user()->conversations()
            ->with(['users', 'latestMessage'])
            ->get()
            ->sortByDesc(fn($c) => $c->latestMessage?->created_at);

        return view('operator.chat.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        abort_if(!$conversation->users->contains(auth()->id()), 403);

        $messages = $conversation->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        $conversation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversations = auth()->user()->conversations()
            ->with(['users', 'latestMessage'])
            ->get()
            ->sortByDesc(fn($c) => $c->latestMessage?->created_at);

        return view('operator.chat.index', compact('conversations', 'conversation', 'messages'));
    }

    public function send(Request $request, Conversation $conversation)
    {
        abort_if(!$conversation->users->contains(auth()->id()), 403);

        $request->validate(['body' => 'required|string|max:2000']);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => auth()->id(),
            'body' => $request->body,
        ]);

        return redirect()->back();
    }
}
