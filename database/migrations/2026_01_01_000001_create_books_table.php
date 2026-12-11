<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 180)->index();
            $table->string('author', 140)->index();
            $table->string('isbn', 32)->nullable()->unique();
            $table->string('category', 80)->index();
            $table->string('publisher', 140)->nullable();
            $table->unsignedSmallInteger('published_year')->nullable();
            $table->unsignedInteger('total_copies');
            $table->unsignedInteger('available_copies');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
