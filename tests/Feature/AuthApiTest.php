<?php

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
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
});

afterEach(function (): void {
    Schema::dropIfExists('users');
});

it('registers a user, hashes the password, and authenticates the session', function (): void {
    $response = $this->postJson('/api/auth/register', [
        'name' => 'Rani',
        'email' => 'rani@example.test',
        'password' => 'minang-budaya-aman',
        'password_confirmation' => 'minang-budaya-aman',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.user.name', 'Rani')
        ->assertJsonPath('data.user.email', 'rani@example.test');

    $user = User::query()->where('email', 'rani@example.test')->firstOrFail();
    $this->assertAuthenticatedAs($user);
    expect(Hash::check('minang-budaya-aman', $user->password))->toBeTrue();
});

it('renders and submits the web registration form', function (): void {
    $this->get('/register')
        ->assertOk()
        ->assertSee('Daftar Akun')
        ->assertSee(route('register.post'));

    $this->post(route('register.post'), [
        'name' => 'Rani',
        'email' => 'rani-web@example.test',
        'password' => 'minang-budaya-aman',
        'password_confirmation' => 'minang-budaya-aman',
    ])->assertRedirect(route('home'))
        ->assertSessionHas('status', 'Akun berhasil dibuat.');

    $user = User::query()->where('email', 'rani-web@example.test')->firstOrFail();
    $this->assertAuthenticatedAs($user);
    expect(Hash::check('minang-budaya-aman', $user->password))->toBeTrue();
});

it('logs in with valid credentials and rejects invalid credentials with a 422 response', function (): void {
    $user = User::factory()->create([
        'email' => 'uda@example.test',
        'password' => 'password-yang-benar',
    ]);

    $this->postJson('/api/auth/login', [
        'email' => 'uda@example.test',
        'password' => 'password-yang-benar',
    ])->assertOk()
        ->assertJsonPath('data.user.id', $user->id);

    $this->postJson('/api/auth/logout')->assertOk();
    $this->assertGuest();

    $this->postJson('/api/auth/login', [
        'email' => 'uda@example.test',
        'password' => 'password-salah',
    ])->assertUnprocessable()
        ->assertJsonPath('errors.email.0', 'Email atau kata sandi tidak valid.');
});

it('returns the session csrf token for browser clients', function (): void {
    $response = $this->getJson('/api/auth/csrf-token');

    $response->assertOk()
        ->assertJsonStructure(['data' => ['csrf_token']]);

    expect($response->json('data.csrf_token'))->toBeString()->not->toBeEmpty();
});

it('returns 401 when an unauthenticated request asks for the current user', function (): void {
    $response = $this->getJson('/api/auth/user');

    $response->assertUnauthorized();
});
