<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('quiz_attempts')) {
            Schema::create('quiz_attempts', function (Blueprint $table): void {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
                $table->unsignedTinyInteger('total_questions');
                $table->unsignedTinyInteger('score')->default(0);
                $table->timestamp('finished_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('quiz_attempt_answers')) {
            Schema::create('quiz_attempt_answers', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('attempt_id')
                    ->constrained('quiz_attempts')
                    ->cascadeOnDelete();
                $table->foreignId('question_id')
                    ->constrained('quiz_questions')
                    ->cascadeOnDelete();
                $table->foreignId('option_id')
                    ->nullable()
                    ->constrained('quiz_options')
                    ->nullOnDelete();
                $table->boolean('is_correct')->default(false);
                $table->unique(['attempt_id', 'question_id']);
            });
        }
    }

    public function down(): void
    {
        // These tables may have existed before this migration adopted them.
    }
};
