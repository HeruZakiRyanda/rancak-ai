<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Services\RancakAi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $percakapan = ChatConversation::where('user_id', auth()->id())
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

        $percakapan = $request->user()->chatConversations()->create([
            'judul' => Str::limit($data['pertanyaan'], 40),
        ]);

        $percakapan->messages()->create([
            'role' => 'user',
            'isi' => $data['pertanyaan'],
        ]);

        $percakapan->messages()->create([
            'role' => 'assistant',
            'isi' => $ai->tanya($data['pertanyaan']),
        ]);

        return redirect()->route('chat.show', $percakapan);
    }

    public function show(ChatConversation $chatConversation)
    {
        abort_if($chatConversation->user_id !== auth()->id(), 403);

        $chatConversation->load('messages');

        return view('chat.show', ['percakapan' => $chatConversation]);
    }

    public function kirim(Request $request, ChatConversation $chatConversation, RancakAi $ai)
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
            'isi' => $data['pertanyaan'],
        ]);

        $chatConversation->messages()->create([
            'role' => 'assistant',
            'isi' => $ai->tanya($data['pertanyaan'], $riwayat),
        ]);

        return redirect()->route('chat.show', $chatConversation);
    }
}