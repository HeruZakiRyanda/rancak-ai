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
        if (! Schema::hasTable('quiz_questions')) {
            Schema::create('quiz_questions', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('category_id')->nullable();
                $table->text('question');
                $table->text('explanation')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('quiz_options')) {
            Schema::create('quiz_options', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('question_id')
                    ->constrained('quiz_questions')
                    ->cascadeOnDelete();
                $table->string('text');
                $table->boolean('is_correct')->default(false);
            });
        }
    }

    public function down(): void
    {
        // These tables may have existed before this migration adopted them.
    }
};
