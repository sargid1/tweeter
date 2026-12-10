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
        if (!Schema::hasTable('tweetusers')) {
            Schema::create('tweetusers', function (Blueprint $table) {
                $table->integer('user_id')->autoIncrement(); // Signed INT primary key
                $table->string('username', 45);
                $table->string('password', 255);
                $table->string('profile', 255)->nullable();
                $table->string('openid', 45)->nullable();
                $table->integer('user_type');
                $table->string('md5_sum', 255)->nullable();
                $table->dateTime('created_at')->useCurrent();
                $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tweetusers');
    }

    
};
