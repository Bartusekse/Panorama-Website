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
        if (Schema::hasTable('news') && !Schema::hasColumn('news', 'title')) {
            Schema::table('news', function (Blueprint $table) {
                $table->string('title')->after('id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('news') && Schema::hasColumn('news', 'title')) {
            Schema::table('news', function (Blueprint $table) {
                $table->dropColumn('title');
            });
        }
    }
};
