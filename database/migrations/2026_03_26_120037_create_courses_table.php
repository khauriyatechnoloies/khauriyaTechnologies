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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();

            $table->text('short_description')->nullable();
            $table->longText('long_description')->nullable();

            $table->decimal('price', 10, 2)->default(0);

            $table->string('level')->nullable();
            $table->string('language')->nullable();
            $table->date('start_date')->nullable();
            $table->boolean('certificate')->default(false);
            $table->string('duration')->nullable();

            $table->string('tutor_name')->nullable();
            $table->string('thumbnail')->nullable();

            $table->integer('total_enrollments')->default(0);
            $table->float('rating')->default(0);
            $table->integer('rating_count')->default(0);

            // ✅ SEO META FIELDS
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
