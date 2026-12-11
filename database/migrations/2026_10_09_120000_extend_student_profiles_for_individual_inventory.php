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
 *
 *  Extends student_profiles to match the official CHMSU form
 *  "Student's Individual Inventory (New Students)" — F.11-OGS-CHMSU (Rev. 1).
 *  Additive only: adds nullable columns and two related tables; does not
 *  alter or drop any existing column.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            // --- Personal Information (additions) ---
            $table->string('email_address')->nullable()->after('contact_number');
            $table->string('current_address', 500)->nullable()->after('home_address');
            $table->string('place_of_birth')->nullable()->after('date_of_birth');
            $table->string('sexual_orientation')->nullable()->after('sex'); // straight/lesbian/gay/bisexual/transgender/rather_not_say/others
            $table->string('sexual_orientation_other')->nullable()->after('sexual_orientation');
            $table->decimal('height_cm', 5, 1)->nullable()->after('nationality');
            $table->decimal('weight_kg', 5, 1)->nullable()->after('height_cm');
            $table->string('last_school_attended')->nullable()->after('academic_status');
            $table->string('general_average')->nullable()->after('last_school_attended'); // HS/SHS/College GWA
            $table->string('strand_course')->nullable()->after('general_average'); // SHS strand / prev course

            // 'student_type' enum (regular/irregular/transferee/returnee) can't hold
            // Freshmen/Shiftee from the form, so capture the form value separately.
            $table->string('enrollment_type')->nullable()->after('student_type'); // freshman/shiftee/transferee/returnee

            // --- Family Background (parents — extended) ---
            foreach (['father', 'mother'] as $p) {
                $table->unsignedTinyInteger("{$p}_age")->nullable();
                $table->string("{$p}_birthplace")->nullable();
                $table->string("{$p}_nationality")->nullable();
                $table->string("{$p}_religion")->nullable();
                $table->boolean("{$p}_is_deceased")->default(false);
                $table->string("{$p}_cause_of_death")->nullable();
                $table->string("{$p}_year_of_death", 10)->nullable();
                $table->string("{$p}_educational_attainment")->nullable();
            }

            // Marital relationship of parents (form wording differs from parents_status)
            $table->string('parents_marital_relationship')->nullable();
            $table->string('parents_marital_other')->nullable();

            // --- Socioeconomic / schooling support ---
            $table->string('birth_order')->nullable();         // e.g. "2nd child"
            $table->unsignedTinyInteger('siblings_employed_count')->nullable();
            $table->string('who_finances_schooling')->nullable(); // parents/spouse/sibling/relative/others
            $table->string('who_finances_other')->nullable();
            $table->string('weekly_allowance')->nullable();

            // --- Nature of residence while studying ---
            $table->string('residence_type')->nullable(); // family_home/rented_apartment/boarding_house/dorm/rented_room/married_sibling_house/relatives_house/others
            $table->string('residence_other')->nullable();

            // --- Equity Target Group Affiliation (Page 2) ---
            // keep existing is_pwd/pwd_details; add the rest.
            $table->boolean('is_ip')->default(false);              // Indigenous People
            $table->boolean('is_4ps')->default(false);             // 4Ps beneficiary
            $table->boolean('is_solo_parent')->default(false);
            $table->boolean('is_child_of_solo_parent')->default(false);
            $table->string('solo_parent_living_with')->nullable(); // mother/father
            $table->boolean('is_orphan')->default(false);
            $table->boolean('is_first_generation')->default(false);
            $table->boolean('is_child_of_rebel_returnee')->default(false);
            $table->boolean('is_child_of_farmer_fisherfolk')->default(false);
            $table->boolean('is_gida')->default(false);            // Geographically Isolated & Disadvantaged Area
            $table->boolean('income_below_10k')->default(false);
            $table->text('equity_proof_notes')->nullable();

            // --- Concerns (Page 2, Section VI) ---
            $table->boolean('willing_to_discuss_concerns')->nullable();
            $table->boolean('has_current_concern')->nullable();
            $table->boolean('consulted_professional')->nullable();
            $table->text('consulted_professional_details')->nullable();

            // --- Remarks (counselor only, Section VII) ---
            $table->text('counselor_remarks')->nullable();

            // --- Data Privacy consent + signature (certification block) ---
            $table->boolean('data_privacy_consent')->default(false);
            $table->timestamp('data_privacy_consented_at')->nullable();
            $table->string('inventory_signature_name')->nullable(); // signature over printed name
            $table->date('inventory_signed_date')->nullable();
            $table->timestamp('inventory_submitted_at')->nullable(); // marks the F.11 as completed
        });

        // --- Siblings (Home & Family Background, eldest to youngest) ---
        Schema::create('student_siblings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('sex', ['male', 'female'])->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0); // eldest first
            $table->timestamps();
        });

        // --- Educational Background table (Elementary -> College) ---
        Schema::create('student_educational_backgrounds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained()->cascadeOnDelete();
            $table->string('level'); // elementary/junior_high/senior_high/vocational/college
            $table->string('school')->nullable();
            $table->string('year_covered')->nullable();
            $table->string('school_ownership')->nullable(); // public/private
            $table->string('honor_received')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_educational_backgrounds');
        Schema::dropIfExists('student_siblings');

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'email_address', 'current_address', 'place_of_birth',
                'sexual_orientation', 'sexual_orientation_other',
                'height_cm', 'weight_kg',
                'last_school_attended', 'general_average', 'strand_course',
                'enrollment_type',
                'father_age', 'father_birthplace', 'father_nationality', 'father_religion',
                'father_is_deceased', 'father_cause_of_death', 'father_year_of_death', 'father_educational_attainment',
                'mother_age', 'mother_birthplace', 'mother_nationality', 'mother_religion',
                'mother_is_deceased', 'mother_cause_of_death', 'mother_year_of_death', 'mother_educational_attainment',
                'parents_marital_relationship', 'parents_marital_other',
                'birth_order', 'siblings_employed_count', 'who_finances_schooling', 'who_finances_other', 'weekly_allowance',
                'residence_type', 'residence_other',
                'is_ip', 'is_4ps', 'is_solo_parent', 'is_child_of_solo_parent', 'solo_parent_living_with',
                'is_orphan', 'is_first_generation', 'is_child_of_rebel_returnee', 'is_child_of_farmer_fisherfolk',
                'is_gida', 'income_below_10k', 'equity_proof_notes',
                'willing_to_discuss_concerns', 'has_current_concern', 'consulted_professional', 'consulted_professional_details',
                'counselor_remarks',
                'data_privacy_consent', 'data_privacy_consented_at',
                'inventory_signature_name', 'inventory_signed_date', 'inventory_submitted_at',
            ]);
        });
    }
};
