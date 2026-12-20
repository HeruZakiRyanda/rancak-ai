<?php

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    Schema::create('users', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        $table->string('remember_token', 100)->nullable();
        $table->timestamps();
    });

    Schema::create('chat_sessions', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('title');
        $table->timestamps();
    });

    Schema::create('chat_messages', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('chat_session_id')->constrained('chat_sessions')->cascadeOnDelete();
        $table->string('role', 12);
        $table->longText('content');
        $table->timestamps();
    });

    buatTabelBudaya();
});

afterEach(function (): void {
    Schema::dropIfExists('chat_messages');
    Schema::dropIfExists('chat_sessions');
    Schema::dropIfExists('users');
    hapusTabelBudaya();
});

it('saves an authenticated chat exchange and returns the assistant response', function (): void {
    Http::preventStrayRequests();
    Http::fake([
        'api.openai.com/*' => Http::response([
            'choices' => [
                ['message' => ['content' => 'Rumah Gadang memiliki atap bergonjong.']],
            ],
        ]),
    ]);
    config([
        'services.rancak_ai.api_key' => 'test-key',
        'services.rancak_ai.base_url' => 'https://api.openai.com/v1',
        'services.rancak_ai.model' => 'test-model',
    ]);
    $user = User::factory()->create();

    $this->actingAs($user);
    $sessionId = $this->postJson('/api/chat/sessions')
        ->assertCreated()
        ->json('data.id');

    $response = $this->postJson("/api/chat/sessions/{$sessionId}/messages", [
        'content' => 'Apa ciri atap Rumah Gadang?',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.session_id', $sessionId)
        ->assertJsonPath('data.messages.1.role', 'assistant')
        ->assertJsonPath('data.messages.1.content', 'Rumah Gadang memiliki atap bergonjong.');

    $this->assertDatabaseCount('chat_messages', 2);
    $this->assertDatabaseHas('chat_messages', [
        'chat_session_id' => $sessionId,
        'role' => 'user',
        'content' => 'Apa ciri atap Rumah Gadang?',
    ]);
    $this->assertDatabaseHas('chat_messages', [
        'chat_session_id' => $sessionId,
        'role' => 'assistant',
        'content' => 'Rumah Gadang memiliki atap bergonjong.',
    ]);
});

it('includes recent conversation messages in the next AI request', function (): void {
    Http::preventStrayRequests();
    Http::fake([
        'api.openai.com/*' => Http::response([
            'choices' => [
                ['message' => ['content' => 'Baik, saya lanjutkan penjelasannya.']],
            ],
        ]),
    ]);
    config([
        'services.rancak_ai.api_key' => 'test-key',
        'services.rancak_ai.base_url' => 'https://api.openai.com/v1',
        'services.rancak_ai.model' => 'test-model',
    ]);
    $user = User::factory()->create();
    $session = ChatSession::factory()->create([
        'user_id' => $user->id,
        'title' => 'Tentang adat Minang',
    ]);
    ChatMessage::factory()->for($session, 'session')->create([
        'role' => 'user',
        'content' => 'Apa itu matrilineal?',
    ]);

    $this->actingAs($user)
        ->postJson("/api/chat/sessions/{$session->id}/messages", [
            'content' => 'Bisa beri contoh?',
        ])
        ->assertCreated()
        ->assertJsonPath('data.messages.1.content', 'Baik, saya lanjutkan penjelasannya.');

    Http::assertSent(function (Request $request): bool {
        $messages = $request->data()['messages'];

        return $request->url() === 'https://api.openai.com/v1/chat/completions'
            && $messages[1]['content'] === 'Apa itu matrilineal?'
            && $messages[2]['content'] === 'Bisa beri contoh?';
    });
});

it('returns 503 without saving a message when the AI provider is not configured', function (): void {
    Http::preventStrayRequests();
    config(['services.rancak_ai.api_key' => null]);
    $user = User::factory()->create();
    $session = ChatSession::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)
        ->postJson("/api/chat/sessions/{$session->id}/messages", [
            'content' => 'Apa arti pepatah ini?',
        ]);

    $response->assertServiceUnavailable()
        ->assertJsonPath('message', 'Layanan AI belum dikonfigurasi.');

    $this->assertDatabaseCount('chat_messages', 0);
});

it('returns 502 when the AI provider cannot be reached', function (): void {
    Http::preventStrayRequests();
    Http::fake([
        'api.openai.com/*' => Http::failedConnection(),
    ]);
    config([
        'services.rancak_ai.api_key' => 'test-key',
        'services.rancak_ai.base_url' => 'https://api.openai.com/v1',
        'services.rancak_ai.model' => 'test-model',
    ]);
    $user = User::factory()->create();
    $session = ChatSession::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)
        ->postJson("/api/chat/sessions/{$session->id}/messages", [
            'content' => 'Apa arti pepatah ini?',
        ]);

    $response->assertStatus(502);
    $this->assertDatabaseCount('chat_messages', 0);
});

it('returns 404 when a user opens another user chat session', function (): void {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $session = ChatSession::factory()->create([
        'user_id' => $owner->id,
        'title' => 'Percakapan pribadi',
    ]);

    $response = $this->actingAs($otherUser)
        ->getJson("/api/chat/sessions/{$session->id}");

    $response->assertNotFound();
});
