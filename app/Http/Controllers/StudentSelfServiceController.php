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

namespace App\Http\Controllers;

use App\Models\EmergencyContact;
use App\Models\StudentSibling;
use App\Models\StudentEducationalBackground;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentSelfServiceController extends Controller
{
    /**
     * Student-facing profile page — only fields they're allowed to update.
     */
    public function edit(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isStudent(), 403);

        $profile = $user->studentProfile;
        abort_unless($profile, 403, 'No student profile linked. Contact your guidance counselor.');

        $profile->load('emergencyContacts');

        return view('my-profile.edit', compact('profile'));
    }

    /**
     * Student's Individual Inventory (F.11-OGS-CHMSU) — the digital intake form.
     */
    public function inventory(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isStudent(), 403);

        $profile = $user->studentProfile;
        abort_unless($profile, 403, 'No student profile linked. Contact your guidance counselor.');

        $profile->load(['siblings', 'educationalBackgrounds', 'emergencyContacts']);

        return view('my-profile.inventory', compact('profile'));
    }

    /**
     * Save the Individual Inventory.
     */
    public function updateInventory(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isStudent(), 403);
        $profile = $user->studentProfile;
        abort_unless($profile, 403);

        $data = $request->validate([
            // Personal
            'date_of_birth'       => 'nullable|date',
            'place_of_birth'      => 'nullable|string|max:200',
            'sex'                 => 'nullable|in:male,female',
            'sexual_orientation'  => 'nullable|string|max:50',
            'sexual_orientation_other' => 'nullable|string|max:100',
            'civil_status'        => 'nullable|string|max:50',
            'religion'            => 'nullable|string|max:100',
            'nationality'         => 'nullable|string|max:100',
            'height_cm'           => 'nullable|numeric|between:0,300',
            'weight_kg'           => 'nullable|numeric|between:0,500',
            'contact_number'      => 'nullable|string|max:30',
            'email_address'       => 'nullable|email|max:200',
            'home_address'        => 'nullable|string|max:500',
            'current_address'     => 'nullable|string|max:500',
            'enrollment_type'     => 'nullable|in:freshman,shiftee,transferee,returnee',
            'last_school_attended'=> 'nullable|string|max:200',
            'general_average'     => 'nullable|string|max:50',
            'strand_course'       => 'nullable|string|max:150',
            'scholarship'         => 'nullable|string|max:200',

            // Educational background rows
            'education'                   => 'nullable|array',
            'education.*.school'          => 'nullable|string|max:200',
            'education.*.year_covered'    => 'nullable|string|max:50',
            'education.*.school_ownership'=> 'nullable|string|max:20',
            'education.*.honor_received'  => 'nullable|string|max:150',

            // Family — parents
            'father_name' => 'nullable|string|max:200', 'father_age' => 'nullable|integer|min:0|max:150',
            'father_contact' => 'nullable|string|max:30', 'father_birthplace' => 'nullable|string|max:200',
            'father_nationality' => 'nullable|string|max:100', 'father_religion' => 'nullable|string|max:100',
            'father_is_deceased' => 'nullable|boolean', 'father_cause_of_death' => 'nullable|string|max:200',
            'father_year_of_death' => 'nullable|string|max:10', 'father_educational_attainment' => 'nullable|string|max:150',
            'father_occupation' => 'nullable|string|max:200',
            'mother_name' => 'nullable|string|max:200', 'mother_age' => 'nullable|integer|min:0|max:150',
            'mother_contact' => 'nullable|string|max:30', 'mother_birthplace' => 'nullable|string|max:200',
            'mother_nationality' => 'nullable|string|max:100', 'mother_religion' => 'nullable|string|max:100',
            'mother_is_deceased' => 'nullable|boolean', 'mother_cause_of_death' => 'nullable|string|max:200',
            'mother_year_of_death' => 'nullable|string|max:10', 'mother_educational_attainment' => 'nullable|string|max:150',
            'mother_occupation' => 'nullable|string|max:200',

            // Siblings
            'siblings'          => 'nullable|array',
            'siblings.*.name'   => 'nullable|string|max:200',
            'siblings.*.sex'    => 'nullable|in:male,female',

            'parents_marital_relationship' => 'nullable|string|max:100',
            'parents_marital_other'        => 'nullable|string|max:150',
            'birth_order'                  => 'nullable|string|max:50',
            'siblings_employed_count'      => 'nullable|integer|min:0|max:50',
            'who_finances_schooling'       => 'nullable|string|max:50',
            'who_finances_other'           => 'nullable|string|max:150',
            'weekly_allowance'             => 'nullable|string|max:50',
            'monthly_family_income'        => 'nullable|string|max:100',

            // Residence
            'residence_type'  => 'nullable|string|max:60',
            'residence_other' => 'nullable|string|max:150',

            // Equity target group
            'is_pwd' => 'nullable|boolean', 'pwd_details' => 'nullable|string|max:200',
            'is_ip' => 'nullable|boolean', 'is_4ps' => 'nullable|boolean',
            'is_solo_parent' => 'nullable|boolean', 'is_child_of_solo_parent' => 'nullable|boolean',
            'solo_parent_living_with' => 'nullable|in:mother,father',
            'is_orphan' => 'nullable|boolean', 'is_first_generation' => 'nullable|boolean',
            'is_child_of_rebel_returnee' => 'nullable|boolean', 'is_child_of_farmer_fisherfolk' => 'nullable|boolean',
            'is_gida' => 'nullable|boolean', 'income_below_10k' => 'nullable|boolean',
            'equity_proof_notes' => 'nullable|string|max:1000',

            // Concerns
            'willing_to_discuss_concerns' => 'nullable|boolean',
            'has_current_concern' => 'nullable|boolean',
            'consulted_professional' => 'nullable|boolean',
            'consulted_professional_details' => 'nullable|string|max:1000',

            // Consent
            'data_privacy_consent'     => 'accepted',
            'inventory_signature_name' => 'required|string|max:200',
            'inventory_signed_date'    => 'required|date',
        ]);

        // Normalise unchecked booleans to false
        foreach ([
            'father_is_deceased','mother_is_deceased','is_pwd','is_ip','is_4ps','is_solo_parent',
            'is_child_of_solo_parent','is_orphan','is_first_generation','is_child_of_rebel_returnee',
            'is_child_of_farmer_fisherfolk','is_gida','income_below_10k',
        ] as $b) {
            $data[$b] = $request->boolean($b);
        }

        $education = $data['education'] ?? [];
        $siblings  = $data['siblings'] ?? [];
        unset($data['education'], $data['siblings']);

        $data['data_privacy_consent']   = true;
        $data['data_privacy_consented_at'] = now();
        $data['inventory_submitted_at'] = now();

        $profile->update($data);

        // Sync educational background rows (level is the keyed index)
        $profile->educationalBackgrounds()->delete();
        foreach ($education as $level => $row) {
            if (empty($row['school']) && empty($row['year_covered']) && empty($row['honor_received'])) {
                continue;
            }
            $profile->educationalBackgrounds()->create([
                'level'            => $level,
                'school'           => $row['school'] ?? null,
                'year_covered'     => $row['year_covered'] ?? null,
                'school_ownership' => $row['school_ownership'] ?? null,
                'honor_received'   => $row['honor_received'] ?? null,
            ]);
        }

        // Sync siblings (eldest to youngest = form order)
        $profile->siblings()->delete();
        $order = 0;
        foreach ($siblings as $sib) {
            if (empty($sib['name'])) continue;
            $profile->siblings()->create([
                'name'       => $sib['name'],
                'sex'        => $sib['sex'] ?? null,
                'sort_order' => $order++,
            ]);
        }

        return redirect()->route('my-profile.inventory')
            ->with('success', 'Individual Inventory submitted successfully. Thank you!');
    }

    public function update(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isStudent(), 403);

        $profile = $user->studentProfile;
        abort_unless($profile, 403);

        $data = $request->validate([
            // Allowed editable fields ONLY
            'contact_number'    => 'nullable|string|max:30',
            'home_address'      => 'nullable|string|max:500',
            'civil_status'      => 'nullable|string|max:50',
            'religion'          => 'nullable|string|max:100',
            'father_name'       => 'nullable|string|max:200',
            'father_occupation' => 'nullable|string|max:200',
            'father_contact'    => 'nullable|string|max:30',
            'mother_name'       => 'nullable|string|max:200',
            'mother_occupation' => 'nullable|string|max:200',
            'mother_contact'    => 'nullable|string|max:30',
            'guardian_name'     => 'nullable|string|max:200',
            'guardian_relationship' => 'nullable|string|max:100',
            'guardian_contact'  => 'nullable|string|max:30',
            'profile_photo'     => 'nullable|image|max:5120',  // 5MB
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($profile->profile_photo) {
                Storage::disk('public')->delete($profile->profile_photo);
            }
            $data['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $profile->update($data);

        return redirect()->route('my-profile.edit')->with('success', 'Profile updated successfully.');
    }

    /**
     * Add an emergency contact.
     */
    public function storeContact(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isStudent(), 403);
        $profile = $user->studentProfile;
        abort_unless($profile, 403);

        $data = $request->validate([
            'name'           => 'required|string|max:200',
            'relationship'   => 'required|string|max:100',
            'contact_number' => 'required|string|max:30',
            'address'        => 'nullable|string|max:500',
        ]);

        $data['student_profile_id'] = $profile->id;
        $data['is_primary'] = $profile->emergencyContacts()->count() === 0;

        EmergencyContact::create($data);

        return back()->with('success', 'Emergency contact added.');
    }

    public function deleteContact(Request $request, EmergencyContact $contact)
    {
        $user = $request->user();
        abort_unless($user->isStudent(), 403);
        abort_unless($contact->student_profile_id === $user->studentProfile?->id, 403);

        $contact->delete();
        return back()->with('success', 'Contact removed.');
    }
}
