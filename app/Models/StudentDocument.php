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

class StudentDocument extends Model
{
    protected $fillable = [
        'student_profile_id', 'document_type', 'file_name',
        'file_path', 'mime_type', 'file_size', 'uploaded_by',
    ];

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
