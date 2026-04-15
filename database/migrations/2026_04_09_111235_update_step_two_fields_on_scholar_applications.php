<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scholar_applications', function (Blueprint $table) {
            $table->string('domicile')->nullable()->after('email');
            $table->string('has_passport')->nullable()->after('status_target_label');
            $table->string('has_passport_label')->nullable()->after('has_passport');
            $table->string('has_travel_history')->nullable()->after('has_passport_label');
            $table->string('has_travel_history_label')->nullable()->after('has_travel_history');
            $table->string('status_target')->nullable()->change();
            $table->string('status_target_label')->nullable()->change();
            $table->string('budget_range')->nullable()->change();
            $table->string('budget_range_label')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('scholar_applications', function (Blueprint $table) {
            $table->dropColumn([
                'domicile',
                'has_passport',
                'has_passport_label',
                'has_travel_history',
                'has_travel_history_label',
            ]);
        });
    }
};
