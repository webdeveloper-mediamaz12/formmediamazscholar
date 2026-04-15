<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scholar_applications', function (Blueprint $table) {
            $table->id();

            $table->string('study_goal');
            $table->string('study_goal_label');
            $table->text('current_challenge')->nullable();
            $table->string('english_test_status');

            $table->string('full_name');
            $table->string('whatsapp');
            $table->string('email');
            $table->string('country_target')->nullable();
            $table->string('major_target')->nullable();
            $table->string('status_target');
            $table->string('status_target_label');
            $table->string('budget_range');
            $table->string('budget_range_label');

            $table->string('package_id');
            $table->string('package_name');
            $table->unsignedBigInteger('package_price')->default(0);

            $table->string('payment_method');
            $table->string('payment_method_label');
            $table->unsignedBigInteger('admin_fee')->default(0);
            $table->unsignedBigInteger('total_price')->default(0);

            $table->text('notes')->nullable();
            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholar_applications');
    }
};