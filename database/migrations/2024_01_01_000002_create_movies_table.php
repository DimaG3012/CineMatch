<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('original_title')->nullable();
            $table->text('description');
            $table->string('poster')->nullable();
            $table->string('trailer_url')->nullable();
            $table->integer('duration'); // in minutes
            $table->string('age_rating')->default('0+');
            $table->string('country')->nullable();
            $table->year('release_year')->nullable();
            $table->string('director')->nullable();
            $table->string('cast')->nullable();
            $table->decimal('rating', 3, 1)->default(0);
            $table->integer('ratings_count')->default(0);
            $table->enum('status', ['coming_soon', 'now_showing', 'archived'])->default('coming_soon');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
