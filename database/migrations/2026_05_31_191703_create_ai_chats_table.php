<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->date('chat_date')->default(DB::raw('CURRENT_DATE'));
            $table->string('dominant_emotion')->nullable();
            $table->json('emotion_scores')->nullable();
            $table->boolean('alert_sent')->default(false);
            $table->timestamps();

            $table->unique(['student_id', 'chat_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_chats');
    }
};