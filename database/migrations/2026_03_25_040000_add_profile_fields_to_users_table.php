<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('college')->nullable()->after('email');
            $table->string('major')->nullable()->after('college');
            $table->string('gender')->nullable()->after('major');
        });

        Schema::table('user_competition', function (Blueprint $table) {
            $table->unique(['user_id', 'competition_id', 'type'], 'user_competition_unique');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['college', 'major', 'gender']);
        });

        Schema::table('user_competition', function (Blueprint $table) {
            $table->dropUnique('user_competition_unique');
        });
    }
};
