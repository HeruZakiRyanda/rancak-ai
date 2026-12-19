<?php

namespace App\Http\Controllers;

use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class KuisController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question_count' => ['sometimes', 'integer', 'min:1', 'max:20'],
        ]);
        $questionCount = (int) ($validated['question_count'] ?? 5);

        $questions = QuizQuestion::query()
            ->where('is_active', true)
            ->whereHas('options')
            ->with('options')
            ->inRandomOrder()
            ->limit($questionCount)
            ->get();

        if ($questions->count() !== $questionCount) {
            throw ValidationException::withMessages([
                'question_count' => 'Jumlah soal aktif yang tersedia belum mencukupi.',
            ]);
        }

        $attempt = DB::transaction(function () use ($questions, $questionCount): QuizAttempt {
            $attempt = QuizAttempt::query()->create([
                'uuid' => (string) Str::uuid(),
                'user_id' => Auth::id(),
                'total_questions' => $questionCount,
                'score' => 0,
            ]);

            foreach ($questions as $question) {
                $attempt->answers()->create([
                    'question_id' => $question->id,
                    'option_id' => null,
                    'is_correct' => false,
                ]);
            }

            return $attempt;
        });

        return response()->json([
            'data' => [
                'attempt_id' => $attempt->uuid,
                'total_questions' => $attempt->total_questions,
                'questions' => $this->questionPayload($attempt),
            ],
        ], 201);
    }

    public function submit(Request $request, QuizAttempt $attempt): JsonResponse
    {
        $validated = $request->validate([
            'answers' => ['required', 'array', 'size:'.$attempt->total_questions],
            'answers.*.question_id' => ['required', 'integer', 'distinct'],
            'answers.*.option_id' => ['required', 'integer'],
        ]);

        DB::transaction(function () use ($attempt, $validated): void {
            $attempt = QuizAttempt::query()
                ->whereKey($attempt->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            abort_if($attempt->finished_at !== null, 409, 'Kuis ini sudah diselesaikan.');

            $selectedQuestionIds = $attempt->answers()
                ->pluck('question_id')
                ->map(fn (mixed $id): int => (int) $id)
                ->sort()
                ->values();
            $submittedQuestionIds = collect($validated['answers'])
                ->pluck('question_id')
                ->map(fn (mixed $id): int => (int) $id)
                ->sort()
                ->values();

            if ($selectedQuestionIds->all() !== $submittedQuestionIds->all()) {
                throw ValidationException::withMessages([
                    'answers' => 'Jawaban harus mencakup setiap soal dalam kuis ini tepat satu kali.',
                ]);
            }

            $attemptAnswers = $attempt->answers()
                ->with('question')
                ->get()
                ->keyBy('question_id');

            foreach ($validated['answers'] as $submittedAnswer) {
                $answer = $attemptAnswers->get($submittedAnswer['question_id']);
                $option = QuizOption::query()
                    ->where('question_id', $submittedAnswer['question_id'])
                    ->find($submittedAnswer['option_id']);

                if ($answer === null || $option === null) {
                    throw ValidationException::withMessages([
                        'answers' => 'Pilihan jawaban harus berasal dari soal yang diberikan.',
                    ]);
                }

                $answer->update([
                    'option_id' => $option->id,
                    'is_correct' => $option->is_correct,
                ]);
            }

            $attempt->update([
                'score' => $attempt->answers()->where('is_correct', true)->count(),
                'finished_at' => now(),
            ]);
        });

        $updatedAttempt = QuizAttempt::query()->findOrFail($attempt->getKey());

        return response()->json([
            'data' => $this->resultPayload($updatedAttempt),
        ]);
    }

    public function show(QuizAttempt $attempt): JsonResponse
    {
        abort_if(
            $attempt->user_id !== null && (int) $attempt->user_id !== (int) Auth::id(),
            404,
            'Kuis tidak ditemukan.',
        );

        if ($attempt->finished_at !== null) {
            return response()->json([
                'data' => $this->resultPayload($attempt),
            ]);
        }

        return response()->json([
            'data' => [
                'attempt_id' => $attempt->uuid,
                'total_questions' => $attempt->total_questions,
                'questions' => $this->questionPayload($attempt),
            ],
        ]);
    }

    /**
     * @return list<array{id: int, question: string, options: list<array{id: int, text: string}>}>
     */
    private function questionPayload(QuizAttempt $attempt): array
    {
        $attempt->load(['answers.question.options']);

        return $attempt->answers
            ->map(fn (QuizAttemptAnswer $answer): array => [
                'id' => $answer->question->id,
                'question' => $answer->question->question,
                'options' => $answer->question->options
                    ->map(fn (QuizOption $option): array => [
                        'id' => $option->id,
                        'text' => $option->text,
                    ])
                    ->all(),
            ])
            ->all();
    }

    /**
     * @return array{
     *     attempt_id: string,
     *     score: int,
     *     total_questions: int,
     *     percentage: int,
     *     answers: list<array{
     *         question_id: int,
     *         question: string,
     *         selected_option_id: int|null,
     *         selected_option: string|null,
     *         correct_option_id: int|null,
     *         correct_option: string|null,
     *         is_correct: bool,
     *         explanation: string|null
     *     }>
     * }
     */
    private function resultPayload(QuizAttempt $attempt): array
    {
        $attempt->load(['answers.question.options', 'answers.option']);

        return [
            'attempt_id' => $attempt->uuid,
            'score' => $attempt->score,
            'total_questions' => $attempt->total_questions,
            'percentage' => (int) round(($attempt->score / $attempt->total_questions) * 100),
            'answers' => $attempt->answers
                ->map(function (QuizAttemptAnswer $answer): array {
                    $correctOption = $answer->question->options->firstWhere('is_correct', true);

                    return [
                        'question_id' => $answer->question_id,
                        'question' => $answer->question->question,
                        'selected_option_id' => $answer->option_id,
                        'selected_option' => $answer->option?->text,
                        'correct_option_id' => $correctOption?->id,
                        'correct_option' => $correctOption?->text,
                        'is_correct' => $answer->is_correct,
                        'explanation' => $answer->question->explanation,
                    ];
                })
                ->all(),
        ];
    }
}
