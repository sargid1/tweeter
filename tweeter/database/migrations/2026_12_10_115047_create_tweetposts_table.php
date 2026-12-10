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
        if (!Schema::hasTable('tweetpost')) {
            Schema::create('tweetpost', function (Blueprint $table) {
                $table->integer('post_id')->autoIncrement();
                $table->integer('user_id');
                $table->string('post_text', 255)->nullable();
                $table->string('post_image', 255)->nullable();
                $table->integer('status');
                $table->string('md5_sum', 255)->nullable();
                $table->dateTime('created_at')->nullable()->useCurrent();
                $table->dateTime('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();

                $table->foreign('user_id', 'tweetpost_user_id')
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
        Schema::dropIfExists('tweetposts');
    }
};
