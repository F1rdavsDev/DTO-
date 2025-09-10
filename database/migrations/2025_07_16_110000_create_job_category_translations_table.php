<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('job_category_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_category_id')->constrained()->onDelete('cascade');
            $table->string('locale'); 
            $table->string('name');
            $table->string('slug')->nullable();
        });
        
    }

    public function down()
    {
        Schema::dropIfExists('job_category_translations');
    }
};
