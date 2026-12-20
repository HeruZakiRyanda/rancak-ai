<?php

use App\Models\ChatSession;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    config(['services.groq.key' => null]);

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
});

afterEach(function (): void {
    Schema::dropIfExists('chat_messages');
    Schema::dropIfExists('chat_sessions');
    Schema::dropIfExists('users');
});

it('returns json and saves the exchange when starting a chat from the ai page', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->postJson(route('chat.store'), [
        'pertanyaan' => 'Apa itu Rumah Gadang?',
    ]);

    $response->assertCreated()
        ->assertJsonPath('messages.0.role', 'user')
        ->assertJsonPath('messages.0.content', 'Apa itu Rumah Gadang?')
        ->assertJsonPath('messages.1.role', 'assistant')
        ->assertJsonStructure(['session_id', 'title', 'redirect', 'messages']);

    $sessionId = $response->json('session_id');
    $this->assertDatabaseHas('chat_sessions', ['id' => $sessionId, 'user_id' => $user->id]);
    $this->assertDatabaseCount('chat_messages', 2);
});

it('keeps redirecting regular form submissions to the conversation page', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('chat.store'), ['pertanyaan' => 'Apa itu Rumah Gadang?'])
        ->assertRedirect(route('chat.show', ChatSession::query()->first()));
});

it('returns json for follow-up messages in an existing conversation', function (): void {
    $user = User::factory()->create();
    $session = ChatSession::query()->create([
        'user_id' => $user->id,
        'title' => 'Rumah Gadang',
    ]);

    $this->actingAs($user)
        ->postJson(route('chat.kirim', $session), ['pertanyaan' => 'Ceritakan lebih lanjut.'])
        ->assertCreated()
        ->assertJsonPath('session_id', $session->id)
        ->assertJsonPath('messages.0.role', 'user')
        ->assertJsonPath('messages.0.content', 'Ceritakan lebih lanjut.')
        ->assertJsonPath('messages.1.role', 'assistant');

    $this->assertDatabaseCount('chat_messages', 2);
});

it('validates the question for json chat requests', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('chat.store'), ['pertanyaan' => ''])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('pertanyaan');
});
