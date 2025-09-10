<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index(['name', 'email']);
            $table->index('role');
            $table->index('created_at');
            $table->index(['role', 'created_at']);
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['name', 'email']);
            $table->dropIndex(['role']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['role', 'created_at']);
        });
    }
}; 