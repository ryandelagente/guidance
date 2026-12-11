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

class StudentProfile extends Model
{
    use LogsActivity;

    protected $fillable = [
        'user_id', 'first_name', 'middle_name', 'last_name', 'suffix',
        'date_of_birth', 'sex', 'civil_status', 'religion', 'nationality',
        'contact_number', 'home_address', 'student_id_number', 'college',
        'program', 'year_level', 'student_type', 'scholarship', 'academic_status',
        'father_name', 'father_occupation', 'father_contact',
        'mother_name', 'mother_occupation', 'mother_contact', 'parents_status',
        'guardian_name', 'guardian_relationship', 'guardian_contact',
        'monthly_family_income', 'is_pwd', 'pwd_details', 'is_working_student',
        'profile_photo', 'assigned_counselor_id',

        // --- Individual Inventory (F.11) additions ---
        'email_address', 'current_address', 'place_of_birth',
        'sexual_orientation', 'sexual_orientation_other', 'height_cm', 'weight_kg',
        'last_school_attended', 'general_average', 'strand_course', 'enrollment_type',
        // parents extended
        'father_age', 'father_birthplace', 'father_nationality', 'father_religion',
        'father_is_deceased', 'father_cause_of_death', 'father_year_of_death', 'father_educational_attainment',
        'mother_age', 'mother_birthplace', 'mother_nationality', 'mother_religion',
        'mother_is_deceased', 'mother_cause_of_death', 'mother_year_of_death', 'mother_educational_attainment',
        'parents_marital_relationship', 'parents_marital_other',
        // schooling support
        'birth_order', 'siblings_employed_count', 'who_finances_schooling', 'who_finances_other', 'weekly_allowance',
        // residence
        'residence_type', 'residence_other',
        // equity target group
        'is_ip', 'is_4ps', 'is_solo_parent', 'is_child_of_solo_parent', 'solo_parent_living_with',
        'is_orphan', 'is_first_generation', 'is_child_of_rebel_returnee', 'is_child_of_farmer_fisherfolk',
        'is_gida', 'income_below_10k', 'equity_proof_notes',
        // concerns
        'willing_to_discuss_concerns', 'has_current_concern', 'consulted_professional', 'consulted_professional_details',
        // remarks + consent
        'counselor_remarks',
        'data_privacy_consent', 'data_privacy_consented_at',
        'inventory_signature_name', 'inventory_signed_date', 'inventory_submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth'      => 'date',
            'is_pwd'             => 'boolean',
            'is_working_student' => 'boolean',
            // F.11 additions
            'father_is_deceased' => 'boolean',
            'mother_is_deceased' => 'boolean',
            'is_ip'              => 'boolean',
            'is_4ps'             => 'boolean',
            'is_solo_parent'     => 'boolean',
            'is_child_of_solo_parent' => 'boolean',
            'is_orphan'          => 'boolean',
            'is_first_generation' => 'boolean',
            'is_child_of_rebel_returnee' => 'boolean',
            'is_child_of_farmer_fisherfolk' => 'boolean',
            'is_gida'            => 'boolean',
            'income_below_10k'   => 'boolean',
            'willing_to_discuss_concerns' => 'boolean',
            'has_current_concern' => 'boolean',
            'consulted_professional' => 'boolean',
            'data_privacy_consent' => 'boolean',
            'data_privacy_consented_at' => 'datetime',
            'inventory_signed_date' => 'date',
            'inventory_submitted_at' => 'datetime',
        ];
    }

    public function siblings()
    {
        return $this->hasMany(StudentSibling::class)->orderBy('sort_order');
    }

    public function educationalBackgrounds()
    {
        return $this->hasMany(StudentEducationalBackground::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedCounselor()
    {
        return $this->belongsTo(User::class, 'assigned_counselor_id');
    }

    public function documents()
    {
        return $this->hasMany(StudentDocument::class);
    }

    public function emergencyContacts()
    {
        return $this->hasMany(EmergencyContact::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function counselingSessions()
    {
        return $this->hasMany(CounselingSession::class);
    }

    public function referrals()
    {
        return $this->hasMany(Referral::class);
    }

    public function disciplinaryRecords()
    {
        return $this->hasMany(DisciplinaryRecord::class);
    }

    public function testResults()
    {
        return $this->hasMany(TestResult::class);
    }

    public function clearanceRequests()
    {
        return $this->hasMany(ClearanceRequest::class);
    }

    public function certificates()
    {
        return $this->hasMany(GoodMoralCertificate::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name} {$this->suffix}");
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }
}
