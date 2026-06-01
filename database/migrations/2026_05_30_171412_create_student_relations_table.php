<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_relations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('related_user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('role', ['parent', 'counselor']);
            $table->timestamps();

            $table->unique(['student_id', 'related_user_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_relations');
    }
};