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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug');
            $table->string('thumbnail_path')->nullable();
            $table->text('content');
            $table->enum('type', ['text', 'video'])->default('text');
            $table->enum('video_source', ['upload', 'url'])->nullable();
            $table->unsignedInteger('order')->default(1);
            $table->unique(['course_id', 'slug']); // Unique Composite Key.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }

};