<?php

use App\Models\QuizAttempt;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use App\Models\User;
use Database\Seeders\TekatekiSeeder;
use Illuminate\Database\Schema\Blueprint;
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

    Schema::create('quiz_questions', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('category_id')->nullable();
        $table->text('question');
        $table->text('explanation')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });

    Schema::create('quiz_options', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('question_id')->constrained('quiz_questions')->cascadeOnDelete();
        $table->string('text');
        $table->boolean('is_correct')->default(false);
    });

    Schema::create('quiz_attempts', function (Blueprint $table): void {
        $table->id();
        $table->uuid('uuid')->unique();
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        $table->unsignedTinyInteger('total_questions');
        $table->unsignedTinyInteger('score')->default(0);
        $table->timestamp('finished_at')->nullable();
        $table->timestamps();
    });

    Schema::create('quiz_attempt_answers', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('attempt_id')->constrained('quiz_attempts')->cascadeOnDelete();
        $table->foreignId('question_id')->constrained('quiz_questions')->cascadeOnDelete();
        $table->foreignId('option_id')->nullable()->constrained('quiz_options')->nullOnDelete();
        $table->boolean('is_correct')->default(false);
        $table->unique(['attempt_id', 'question_id']);
    });
});

afterEach(function (): void {
    Schema::dropIfExists('quiz_attempt_answers');
    Schema::dropIfExists('quiz_attempts');
    Schema::dropIfExists('quiz_options');
    Schema::dropIfExists('quiz_questions');
    Schema::dropIfExists('users');
});

/**
 * @param  array<string, bool>  $options
 */
function createQuestionWithOptions(string $questionText, array $options): QuizQuestion
{
    $question = QuizQuestion::factory()->create([
        'question' => $questionText,
    ]);

    foreach ($options as $text => $isCorrect) {
        QuizOption::factory()->for($question, 'question')->create([
            'text' => $text,
            'is_correct' => $isCorrect,
        ]);
    }

    return $question;
}

it('creates an attempt with the requested questions without exposing correct answers', function (): void {
    $firstQuestion = createQuestionWithOptions('Apa bentuk atap Rumah Gadang?', [
        'Gonjong' => true,
        'Limas' => false,
    ]);
    $secondQuestion = createQuestionWithOptions('Apa nama tarian dengan piring?', [
        'Tari Piring' => true,
        'Tari Saman' => false,
    ]);

    $response = $this->postJson('/api/quiz/attempts', [
        'question_count' => 2,
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.total_questions', 2);

    $questions = $response->json('data.questions');
    expect($questions)->toHaveCount(2);

    foreach ($questions as $question) {
        foreach ($question['options'] as $option) {
            expect(array_keys($option))->toBe(['id', 'text']);
        }
    }

    $attempt = QuizAttempt::query()
        ->where('uuid', $response->json('data.attempt_id'))
        ->firstOrFail();

    $this->assertDatabaseHas('quiz_attempts', [
        'id' => $attempt->id,
        'total_questions' => 2,
        'score' => 0,
        'finished_at' => null,
    ]);
    $this->assertDatabaseHas('quiz_attempt_answers', [
        'attempt_id' => $attempt->id,
        'question_id' => $firstQuestion->id,
        'option_id' => null,
    ]);
    $this->assertDatabaseHas('quiz_attempt_answers', [
        'attempt_id' => $attempt->id,
        'question_id' => $secondQuestion->id,
        'option_id' => null,
    ]);
});

it('scores submitted answers on the server and saves the completed result', function (): void {
    $correctQuestion = createQuestionWithOptions('Apa bentuk atap Rumah Gadang?', [
        'Gonjong' => true,
        'Limas' => false,
    ]);
    $incorrectQuestion = createQuestionWithOptions('Apa nama tarian dengan piring?', [
        'Tari Piring' => true,
        'Tari Saman' => false,
    ]);

    $startResponse = $this->postJson('/api/quiz/attempts', [
        'question_count' => 2,
    ])->assertCreated();

    $attemptId = $startResponse->json('data.attempt_id');
    $answers = [
        [
            'question_id' => $correctQuestion->id,
            'option_id' => $correctQuestion->options()->where('text', 'Gonjong')->value('id'),
            'is_correct' => false,
        ],
        [
            'question_id' => $incorrectQuestion->id,
            'option_id' => $incorrectQuestion->options()->where('text', 'Tari Saman')->value('id'),
            'is_correct' => true,
        ],
    ];

    $response = $this->postJson("/api/quiz/attempts/{$attemptId}/submit", [
        'answers' => $answers,
        'score' => 2,
    ]);

    $response->assertOk()
        ->assertJsonPath('data.score', 1)
        ->assertJsonPath('data.total_questions', 2)
        ->assertJsonPath('data.percentage', 50);

    $attempt = QuizAttempt::query()->where('uuid', $attemptId)->firstOrFail();
    $this->assertDatabaseHas('quiz_attempts', [
        'id' => $attempt->id,
        'score' => 1,
    ]);
    $this->assertNotNull($attempt->fresh()->finished_at);
    $this->assertDatabaseHas('quiz_attempt_answers', [
        'attempt_id' => $attempt->id,
        'question_id' => $correctQuestion->id,
        'is_correct' => true,
    ]);
    $this->assertDatabaseHas('quiz_attempt_answers', [
        'attempt_id' => $attempt->id,
        'question_id' => $incorrectQuestion->id,
        'is_correct' => false,
    ]);
});

it('rejects answers for questions outside the attempt with a 422 response', function (): void {
    createQuestionWithOptions('Soal aktif?', [
        'Benar' => true,
        'Salah' => false,
    ]);
    $inactiveQuestion = createQuestionWithOptions('Soal yang tidak dipilih?', [
        'Pilihan A' => true,
        'Pilihan B' => false,
    ]);
    $inactiveQuestion->update(['is_active' => false]);

    $startResponse = $this->postJson('/api/quiz/attempts', [
        'question_count' => 1,
    ])->assertCreated();
    $attemptId = $startResponse->json('data.attempt_id');

    $response = $this->postJson("/api/quiz/attempts/{$attemptId}/submit", [
        'answers' => [
            [
                'question_id' => $inactiveQuestion->id,
                'option_id' => $inactiveQuestion->options()->value('id'),
            ],
        ],
    ]);

    $response->assertUnprocessable()
        ->assertJsonPath(
            'errors.answers.0',
            'Jawaban harus mencakup setiap soal dalam kuis ini tepat satu kali.',
        );

    $attempt = QuizAttempt::query()->where('uuid', $attemptId)->firstOrFail();
    $this->assertNull($attempt->finished_at);
    $this->assertDatabaseHas('quiz_attempt_answers', [
        'attempt_id' => $attempt->id,
        'option_id' => null,
        'is_correct' => false,
    ]);
});

it('rejects an option that belongs to a different question with a 422 response', function (): void {
    $selectedQuestion = createQuestionWithOptions('Soal yang dipilih?', [
        'Jawaban benar' => true,
        'Jawaban salah' => false,
    ]);
    $otherQuestion = createQuestionWithOptions('Soal lain?', [
        'Pilihan A' => true,
        'Pilihan B' => false,
    ]);
    $otherQuestion->update(['is_active' => false]);

    $attemptId = $this->postJson('/api/quiz/attempts', [
        'question_count' => 1,
    ])->assertCreated()->json('data.attempt_id');

    $response = $this->postJson("/api/quiz/attempts/{$attemptId}/submit", [
        'answers' => [
            [
                'question_id' => $selectedQuestion->id,
                'option_id' => $otherQuestion->options()->value('id'),
            ],
        ],
    ]);

    $response->assertUnprocessable()
        ->assertJsonPath(
            'errors.answers.0',
            'Pilihan jawaban harus berasal dari soal yang diberikan.',
        );

    $attempt = QuizAttempt::query()->where('uuid', $attemptId)->firstOrFail();
    $this->assertNull($attempt->finished_at);
    $this->assertDatabaseHas('quiz_attempt_answers', [
        'attempt_id' => $attempt->id,
        'question_id' => $selectedQuestion->id,
        'option_id' => null,
    ]);
});

it('does not create an attempt when too few active questions are available', function (): void {
    $response = $this->postJson('/api/quiz/attempts', [
        'question_count' => 1,
    ]);

    $response->assertUnprocessable()
        ->assertJsonPath(
            'errors.question_count.0',
            'Jumlah soal aktif yang tersedia belum mencukupi.',
        );

    $this->assertDatabaseCount('quiz_attempts', 0);
});

it('returns a 409 response when an attempt is submitted more than once', function (): void {
    $question = createQuestionWithOptions('Apa bentuk atap Rumah Gadang?', [
        'Gonjong' => true,
        'Limas' => false,
    ]);
    $attemptId = $this->postJson('/api/quiz/attempts', [
        'question_count' => 1,
    ])->assertCreated()->json('data.attempt_id');
    $answers = [
        [
            'question_id' => $question->id,
            'option_id' => $question->options()->where('text', 'Gonjong')->value('id'),
        ],
    ];

    $this->postJson("/api/quiz/attempts/{$attemptId}/submit", [
        'answers' => $answers,
    ])->assertOk();

    $this->postJson("/api/quiz/attempts/{$attemptId}/submit", [
        'answers' => $answers,
    ])->assertConflict();
});

it('returns the result and explanations for a completed attempt', function (): void {
    $question = createQuestionWithOptions('Apa bentuk atap Rumah Gadang?', [
        'Gonjong' => true,
        'Limas' => false,
    ]);
    $attemptId = $this->postJson('/api/quiz/attempts', [
        'question_count' => 1,
    ])->assertCreated()->json('data.attempt_id');

    $this->postJson("/api/quiz/attempts/{$attemptId}/submit", [
        'answers' => [
            [
                'question_id' => $question->id,
                'option_id' => $question->options()->where('text', 'Gonjong')->value('id'),
            ],
        ],
    ])->assertOk();

    $response = $this->getJson("/api/quiz/attempts/{$attemptId}");

    $response->assertOk()
        ->assertJsonPath('data.attempt_id', $attemptId)
        ->assertJsonPath('data.score', 1)
        ->assertJsonPath('data.answers.0.question', 'Apa bentuk atap Rumah Gadang?')
        ->assertJsonPath('data.answers.0.correct_option', 'Gonjong')
        ->assertJsonPath('data.answers.0.explanation', $question->explanation);
});

it('seeds quiz questions and options idempotently', function (): void {
    $seeder = new TekatekiSeeder;
    $seeder->run();
    $seeder->run();

    $this->assertDatabaseCount('quiz_questions', 5);
    $this->assertDatabaseCount('quiz_options', 20);
    $this->assertDatabaseHas('quiz_options', [
        'text' => 'Kitabullah',
        'is_correct' => true,
    ]);
});

it('returns a 404 response when another user requests a private attempt', function (): void {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $attempt = QuizAttempt::factory()->create([
        'user_id' => $owner->id,
        'total_questions' => 1,
    ]);

    $response = $this->actingAs($otherUser)
        ->getJson("/api/quiz/attempts/{$attempt->uuid}");

    $response->assertNotFound();
});
