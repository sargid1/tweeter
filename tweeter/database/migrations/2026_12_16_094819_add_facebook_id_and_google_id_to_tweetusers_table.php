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
        if (! Schema::hasTable('tweetusers')) {
            return;
        }

        Schema::table('tweetusers', function (Blueprint $table) {
            if (! Schema::hasColumn('tweetusers', 'google_id')) {
                $table->string('google_id')->nullable()->unique()->after('openid');
            }

            if (! Schema::hasColumn('tweetusers', 'facebook_id')) {
                $table->string('facebook_id')->nullable()->unique()->after('openid');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('tweetusers')) {
            return;
        }

        Schema::table('tweetusers', function (Blueprint $table) {
            if (Schema::hasColumn('tweetusers', 'facebook_id')) {
                $table->dropUnique(['facebook_id']);
                $table->dropColumn('facebook_id');
            }

            if (Schema::hasColumn('tweetusers', 'google_id')) {
                $table->dropUnique(['google_id']);
                $table->dropColumn('google_id');
            }
        });
    }
};
