<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScholarApplication extends Model
{
    protected $fillable = [
        'user_id',
        'plan_status',
        'plan_status_label',
        'study_goal',
        'study_goal_label',
        'current_challenge',
        'english_test_status',
        'full_name',
        'whatsapp',
        'email',
        'domicile',
        'country_target',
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
        'status_target',
        'status_target_label',
        'has_passport',
        'has_passport_label',
        'has_travel_history',
        'has_travel_history_label',
        'package_id',
        'package_name',
        'package_price',
        'mentor_id',
        'mentor_name',
        'mentor_role',
        'mentor_price',
        'service_name',
        'payment_method',
        'payment_method_label',
        'payment_proof_path',
        'admin_fee',
        'total_price',
        'notes',
        'admin_notes',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function claimForUser(User $user): void
    {
        static::query()
            ->whereNull('user_id')
            ->where('email', $user->email)
            ->update(['user_id' => $user->id]);
    }
}
