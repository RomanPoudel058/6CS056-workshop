<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained();
        });

        $firstUserId = DB::table('users')->orderBy('id')->value('id');
        $hasUnassignedCourses = DB::table('courses')->whereNull('user_id')->exists();

        if ($hasUnassignedCourses && $firstUserId === null) {
            throw new RuntimeException('Existing courses need an owner before the user_id column can be required.');
        }

        if ($hasUnassignedCourses) {
            DB::table('courses')->whereNull('user_id')->update(['user_id' => $firstUserId]);
        }

        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
