<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wellness_offerings', function (Blueprint $table) {
            $table->string('youtube_url', 2000)->nullable();
        });

        // Preserve the video previously shown on every existing offering.
        DB::table('wellness_offerings')->update([
            'youtube_url' => 'https://www.youtube.com/watch?v=v7AYKMP6rOE',
        ]);
    }

    public function down(): void
    {
        Schema::table('wellness_offerings', function (Blueprint $table) {
            $table->dropColumn('youtube_url');
        });
    }
};
