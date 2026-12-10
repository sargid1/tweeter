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
        if (!Schema::hasTable('tweetpost_likes')) {
            Schema::create('tweetpost_likes', function (Blueprint $table) {
                $table->integer('like_id')->autoIncrement();
                $table->integer('post_id');
                $table->integer('user_id');
                $table->integer('status');
                $table->string('md5_sum', 255);
                $table->dateTime('created_at')->nullable()->useCurrent();
                $table->dateTime('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();

                $table->foreign('post_id', 'tweetpost_likes_post_id')
                      ->references('post_id')
                      ->on('tweetpost')
                      ->onDelete('no action')
                      ->onUpdate('no action');

                $table->foreign('user_id', 'tweetpost_likes_user_id')
                      ->references('user_id')
                      ->on('tweetusers')
                      ->onDelete('no action')
                      ->onUpdate('no action');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tweetpost_likes');
    }
};
