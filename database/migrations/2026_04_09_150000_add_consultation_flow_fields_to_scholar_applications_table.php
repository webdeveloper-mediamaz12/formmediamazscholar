<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scholar_applications', function (Blueprint $table) {
            $table->string('plan_status')->nullable()->after('user_id');
            $table->string('plan_status_label')->nullable()->after('plan_status');
            $table->string('major_clarity')->nullable()->after('country_target');
            $table->string('country_clarity')->nullable()->after('major_clarity');
            $table->string('university_clarity')->nullable()->after('country_clarity');
            $table->text('confusion_area')->nullable()->after('university_clarity');
            $table->text('search_stage')->nullable()->after('confusion_area');
            $table->text('current_knowledge')->nullable()->after('search_stage');
            $table->string('guidance_interest')->nullable()->after('current_knowledge');
            $table->string('guidance_interest_label')->nullable()->after('guidance_interest');
            $table->string('mentoring_preference')->nullable()->after('guidance_interest_label');
            $table->string('mentoring_preference_label')->nullable()->after('mentoring_preference');
            $table->string('preparation_timeline')->nullable()->after('mentoring_preference_label');
            $table->string('preparation_timeline_label')->nullable()->after('preparation_timeline');
            $table->string('wants_initial_consultation')->nullable()->after('preparation_timeline_label');
            $table->string('wants_initial_consultation_label')->nullable()->after('wants_initial_consultation');
            $table->string('mentor_id')->nullable()->after('package_price');
            $table->string('mentor_name')->nullable()->after('mentor_id');
            $table->string('mentor_role')->nullable()->after('mentor_name');
            $table->unsignedBigInteger('mentor_price')->default(0)->after('mentor_role');
            $table->string('service_name')->nullable()->after('mentor_price');
            $table->string('payment_proof_path')->nullable()->after('payment_method_label');
        });
    }

    public function down(): void
    {
        Schema::table('scholar_applications', function (Blueprint $table) {
            $table->dropColumn([
                'plan_status',
                'plan_status_label',
                'major_clarity',
                'country_clarity',
                'university_clarity',
                'confusion_area',
                'search_stage',
                'current_knowledge',
                'guidance_interest',
                'guidance_interest_label',
                'mentoring_preference',
                'mentoring_preference_label',
                'preparation_timeline',
                'preparation_timeline_label',
                'wants_initial_consultation',
                'wants_initial_consultation_label',
                'mentor_id',
                'mentor_name',
                'mentor_role',
                'mentor_price',
                'service_name',
                'payment_proof_path',
            ]);
        });
    }
};
