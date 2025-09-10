<?php

        use Illuminate\Database\Migrations\Migration;
        use Illuminate\Database\Schema\Blueprint;
        use Illuminate\Support\Facades\Schema;

        return new class extends Migration
        {

        public function up()
        {
            Schema::create('job_applications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('job_post_id')->constrained()->onDelete('cascade');
                $table->text('cover_letter')->nullable();
                $table->string('resume')->nullable();
                $table->enum('status', ['pending','viewed','accepted','rejected'])->default('pending');
                $table->timestamps();
            });
        }

        public function down()
        {
            Schema::dropIfExists('job_applications');
        }

        };

