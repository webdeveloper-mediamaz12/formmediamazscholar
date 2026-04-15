<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scholar_applications', function (Blueprint $table) {
            $table->string('study_goal')->nullable()->change();
            $table->string('study_goal_label')->nullable()->change();
            $table->string('english_test_status')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('scholar_applications', function (Blueprint $table) {
            $table->string('study_goal')->nullable(false)->change();
            $table->string('study_goal_label')->nullable(false)->change();
            $table->string('english_test_status')->nullable(false)->change();
        });
    }
};
