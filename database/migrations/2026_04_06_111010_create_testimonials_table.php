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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();

            // Who said it
            $table->string('name');

            // Optional: designation/company
            $table->string('designation')->nullable();

            // Feedback text
            $table->text('message');

            // Star rating (1–5)
            $table->tinyInteger('rating')->default(5);

            // Optional profile image
            $table->string('image')->nullable();

            // Optional link to user (if logged-in testimonials)
            // $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
