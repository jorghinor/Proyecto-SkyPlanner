<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_story_scopes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('color')->nullable();
            $table->timestamps();
        });

        Schema::create('user_story_priorities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->integer('weight')->default(0);
            $table->string('color')->nullable();
            $table->timestamps();
        });

        Schema::create('task_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('task_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('time_boxes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('hours', 8, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_boxes');
        Schema::dropIfExists('task_statuses');
        Schema::dropIfExists('task_types');
        Schema::dropIfExists('user_story_priorities');
        Schema::dropIfExists('user_story_scopes');
    }
};
