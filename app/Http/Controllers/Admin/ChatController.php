<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $conversations = auth()->user()->conversations()
            ->with(['users', 'latestMessage'])
            ->get()
            ->sortByDesc(fn($c) => $c->latestMessage?->created_at);

        $operators = User::where('role', 'operator')->where('is_active', true)->get();

        return view('admin.chat.index', compact('conversations', 'operators'));
    }

    public function show(Conversation $conversation)
    {
        abort_if(!$conversation->users->contains(auth()->id()), 403);

        $messages = $conversation->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark unread messages as read
        $conversation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversations = auth()->user()->conversations()
            ->with(['users', 'latestMessage'])
            ->get()
            ->sortByDesc(fn($c) => $c->latestMessage?->created_at);

        return view('admin.chat.index', compact('conversations', 'conversation', 'messages'));
    }

    public function send(Request $request, Conversation $conversation)
    {
        abort_if(!$conversation->users->contains(auth()->id()), 403);

        $request->validate(['body' => 'required|string|max:2000']);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => auth()->id(),
            'body' => $request->body,
        ]);

        // TODO: broadcast NewMessage event via Reverb

        return redirect()->back();
    }

    public function start(User $user)
    {
        $conversation = Conversation::between(auth()->id(), $user->id);
        return redirect()->route('admin.chat.show', $conversation);
    }

    public function destroy(Conversation $conversation)
    {
        $conversation->messages()->delete();
        $conversation->users()->detach();
        $conversation->delete();

        return redirect()->route('admin.chat.index')->with('success', __('chat.deleted'));
    }
}
