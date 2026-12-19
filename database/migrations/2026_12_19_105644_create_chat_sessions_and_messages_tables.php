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
        if (! Schema::hasTable('chat_sessions')) {
            Schema::create('chat_sessions', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
                $table->string('title');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('chat_messages') && ! Schema::hasColumn('chat_messages', 'chat_session_id')) {
            Schema::rename('chat_messages', 'chat_messages_legacy');
        }

        if (! Schema::hasTable('chat_messages')) {
            Schema::create('chat_messages', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('chat_session_id')
                    ->constrained('chat_sessions')
                    ->cascadeOnDelete();
                $table->string('role', 12);
                $table->longText('content');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // These tables may have existed before this migration adopted them.
    }
};
