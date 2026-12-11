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

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Appointment $appointment): bool
    {
        return $this->touches($user, $appointment);
    }

    public function update(User $user, Appointment $appointment): bool
    {
        // Students can edit their own pending requests; staff can update any they touch.
        if ($user->isStudent()) {
            return $appointment->student_profile_id === ($user->studentProfile->id ?? null)
                && in_array($appointment->status, ['pending', 'confirmed'], true);
        }

        return $this->touches($user, $appointment);
    }

    public function delete(User $user, Appointment $appointment): bool
    {
        return $this->update($user, $appointment);
    }

    /**
     * Director and Super Admin see everything; counselors see their own appointments;
     * students see appointments tied to their profile; faculty/staff have no access here.
     */
    private function touches(User $user, Appointment $appointment): bool
    {
        if ($user->isSuperAdmin() || $user->isGuidanceDirector()) {
            return true;
        }

        if ($user->isCounselor()) {
            return $appointment->counselor_id === $user->id;
        }

        if ($user->isStudent()) {
            return $appointment->student_profile_id === ($user->studentProfile->id ?? null);
        }

        return false;
    }
}
