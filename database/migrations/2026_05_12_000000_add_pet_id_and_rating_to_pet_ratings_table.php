<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pet_ratings', function (Blueprint $table) {
            if (!Schema::hasColumn('pet_ratings', 'pet_id')) {
                $table->unsignedBigInteger('pet_id')->after('id');
            }
            if (!Schema::hasColumn('pet_ratings', 'rating')) {
                $table->tinyInteger('rating')->default(0)->after('pet_id');
            }
            if (!Schema::hasColumn('pet_ratings', 'comment')) {
                $table->text('comment')->nullable()->after('rating');
            }
            if (!Schema::hasColumn('pet_ratings', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('comment');
            }

            // Check if foreign key exists before adding
            $foreignKeyExists = DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_NAME = 'pet_ratings' AND COLUMN_NAME = 'pet_id' AND REFERENCED_TABLE_NAME = 'pets'");
            if (empty($foreignKeyExists)) {
                $table->foreign('pet_id')
                    ->references('id')
                    ->on('pets')
                    ->onDelete('cascade');
            }

            $userForeignKeyExists = DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_NAME = 'pet_ratings' AND COLUMN_NAME = 'user_id' AND REFERENCED_TABLE_NAME = 'users'");
            if (empty($userForeignKeyExists)) {
                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pet_ratings', function (Blueprint $table) {
            if (Schema::hasColumn('pet_ratings', 'pet_id')) {
                $table->dropForeign(['pet_id']);
                $table->dropColumn('pet_id');
            }
            if (Schema::hasColumn('pet_ratings', 'rating')) {
                $table->dropColumn('rating');
            }
            if (Schema::hasColumn('pet_ratings', 'comment')) {
                $table->dropColumn('comment');
            }
            if (Schema::hasColumn('pet_ratings', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });
    }
};
