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

use Illuminate\Database\Eloquent\Model;

class GroupSessionParticipant extends Model
{
    protected $fillable = ['group_session_id', 'student_profile_id', 'attendance'];

    public function groupSession()
    {
        return $this->belongsTo(GroupSession::class);
    }

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class);
    }
}
