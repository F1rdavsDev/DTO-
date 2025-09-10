<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_post_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_post_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('locale', 5)->index(); 
            $table->string('title');
            $table->string('slug')->nullable();
            $table->text('description')->nullable();

            $table->unique(['job_post_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_post_translations');
    }
};
