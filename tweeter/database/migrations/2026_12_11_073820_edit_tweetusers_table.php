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
        if (Schema::hasTable('tweetusers')) {
            Schema::table('tweetusers', function (Blueprint $table) {
                // 3. Rename a column
                $table->renameColumn('username', 'email');

                // 1. Add a new column (use ->after() to control position in MySQL)
                $table->string('firstname', 100)->nullable()->after('password');
                $table->string('lastname', 100)->nullable()->after('firstname');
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
