<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('reviewer_name');
            $table->string('location')->nullable();
            $table->integer('rating')->default(5); // 1-5
            $table->text('review_text');
            $table->string('menu_tag')->nullable(); // menu yang direview
            $table->string('source')->default('langsung'); // langsung, tiktok, instagram, dll
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
