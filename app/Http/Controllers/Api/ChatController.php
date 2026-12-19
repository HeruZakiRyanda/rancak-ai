<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\AiProviderException;
use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\User;
use App\Services\ChatCompletionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $sessions = ChatSession::query()
            ->whereBelongsTo($user)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate((int) ($validated['per_page'] ?? 20))
            ->withQueryString();

        return response()->json($sessions);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
        ]);

        $session = ChatSession::query()->create([
            'user_id' => $user->getKey(),
            'title' => trim($validated['title'] ?? '') ?: 'Percakapan Baru',
        ]);

        return response()->json([
            'data' => [
                'id' => $session->id,
                'title' => $session->title,
                'created_at' => $session->created_at,
            ],
        ], 201);
    }

    public function show(Request $request, int $sessionId): JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        $session = $this->ownedSession($user, $sessionId);
        $session->load(['messages' => fn (Builder $query) => $query->orderBy('id')]);

        return response()->json([
            'data' => [
                'id' => $session->id,
                'title' => $session->title,
                'messages' => $session->messages
                    ->map(fn (ChatMessage $message): array => [
                        'id' => $message->id,
                        'role' => $message->role,
                        'content' => $message->content,
                        'created_at' => $message->created_at,
                    ])
                    ->all(),
            ],
        ]);
    }

    public function send(
        Request $request,
        int $sessionId,
        ChatCompletionService $completionService,
    ): JsonResponse {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
        ]);
        $session = $this->ownedSession($user, $sessionId);
        $history = $session->messages()
            ->orderByDesc('id')
            ->limit(12)
            ->get(['role', 'content'])
            ->reverse()
            ->filter(fn (ChatMessage $message): bool => in_array($message->role, ['user', 'assistant'], true))
            ->map(fn (ChatMessage $message): array => [
                'role' => $message->role,
                'content' => $message->content,
            ])
            ->values()
            ->all();

        try {
            $reply = $completionService->reply($history, $validated['content']);
        } catch (AiProviderException $exception) {
            Log::warning('RANCAK AI chat request failed.', [
                'status' => $exception->httpStatus,
            ]);

            return response()->json([
                'message' => $exception->getMessage(),
            ], $exception->httpStatus);
        }

        $messages = DB::transaction(function () use ($session, $validated, $reply): array {
            if ($session->title === 'Percakapan Baru') {
                $session->title = Str::limit($validated['content'], 60);
            }

            $session->touch();
            $userMessage = $session->messages()->create([
                'role' => 'user',
                'content' => $validated['content'],
            ]);
            $assistantMessage = $session->messages()->create([
                'role' => 'assistant',
                'content' => $reply,
            ]);

            return [$userMessage, $assistantMessage];
        });

        return response()->json([
            'data' => [
                'session_id' => $session->id,
                'messages' => array_map(
                    fn (ChatMessage $message): array => [
                        'id' => $message->id,
                        'role' => $message->role,
                        'content' => $message->content,
                        'created_at' => $message->created_at,
                    ],
                    $messages,
                ),
            ],
        ], 201);
    }

    private function ownedSession(User $user, int $sessionId): ChatSession
    {
        return ChatSession::query()
            ->whereBelongsTo($user)
            ->findOrFail($sessionId);
    }
}
