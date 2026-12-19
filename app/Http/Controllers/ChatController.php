<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Services\RancakAi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $percakapan = ChatSession::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('chat.index', [
            'percakapan' => $percakapan,
            'q' => $request->query('q'),
        ]);
    }

    public function store(Request $request, RancakAi $ai)
    {
        $data = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:500'],
        ]);

        $percakapan = $request->user()->chatSessions()->create([
            'title' => Str::limit($data['pertanyaan'], 60),
        ]);

        $percakapan->messages()->create([
            'role' => 'user',
            'content' => $data['pertanyaan'],
        ]);

        $percakapan->messages()->create([
            'role' => 'assistant',
            'content' => $ai->tanya($data['pertanyaan']),
        ]);

        return redirect()->route('chat.show', $percakapan);
    }

    public function show(ChatSession $chatConversation)
    {
        abort_if($chatConversation->user_id !== auth()->id(), 403);

        $chatConversation->load(['messages' => fn ($query) => $query->orderBy('id')]);

        return view('chat.show', ['percakapan' => $chatConversation]);
    }

    public function kirim(Request $request, ChatSession $chatConversation, RancakAi $ai)
    {
        abort_if($chatConversation->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:500'],
        ]);

        $riwayat = $chatConversation->messages()
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->reverse()
            ->values();

        $chatConversation->messages()->create([
            'role' => 'user',
            'content' => $data['pertanyaan'],
        ]);

        $chatConversation->messages()->create([
            'role' => 'assistant',
            'content' => $ai->tanya($data['pertanyaan'], $riwayat),
        ]);

        return redirect()->route('chat.show', $chatConversation);
    }
}
