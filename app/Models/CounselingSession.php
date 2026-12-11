<?php
/**
 * =====================================================================
 *  Guidance Management System (GMS) for CHMSU
 *  ---------------------------------------------------------------------
 *  Copyright (c) 2026 Ryan Jison de la Gente. All Rights Reserved.
 *  Developed by Ryan Jison de la Gente.
 *
 *  This source code is the intellectual property of Ryan Jison de la
 *  Gente and is registered with the Intellectual Property Office of the
 *  Philippines (IPOPHL). Unauthorized reproduction, distribution, or
 *  modification is strictly prohibited.
 * =====================================================================
 */

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class CounselingSession extends Model
{
    use LogsActivity;

    protected $fillable = [
        'appointment_id', 'counselor_id', 'student_profile_id',
        'case_notes', 'recommendations', 'follow_up_date',
        'session_status', 'presenting_concern',
        'counselee_type', 'referred_by',
    ];

    /** F.05 Counseling Log label maps */
    public const CONCERN_LABELS = [
        'academic' => 'Academics', 'personal_social' => 'Personal-Social', 'career' => 'Career/Placement',
        'financial' => 'Financial', 'family' => 'Family', 'mental_health' => 'Mental Health',
        'behavioral' => 'Disciplinary', 'other' => 'Others',
    ];
    public const COUNSELEE_TYPE_LABELS = [
        'walk_in' => 'Walk-in', 'routine' => 'Routine', 'referred' => 'Referred',
    ];
    public const STATUS_LOG_LABELS = [
        'initial' => 'Follow-up', 'ongoing' => 'Follow-up', 'referred' => 'For Referral', 'terminated' => 'Terminated',
    ];

    protected function casts(): array
    {
        return [
            'follow_up_date'  => 'date',
            // AES-256 encryption — only the counselor who knows their PIN can read
            'case_notes'      => 'encrypted',
            'recommendations' => 'encrypted',
        ];
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function counselor()
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class);
    }
}
