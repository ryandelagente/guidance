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
use Illuminate\Database\Eloquent\SoftDeletes;

class DisciplinaryRecord extends Model
{
    use LogsActivity;
    use SoftDeletes;

    protected $fillable = [
        'student_profile_id', 'reported_by', 'handled_by',
        'offense_type', 'offense_category', 'incident_date',
        'description', 'action_taken', 'status',
        'sanction', 'sanction_end_date',
    ];

    protected function casts(): array
    {
        return [
            'incident_date'    => 'date',
            'sanction_end_date' => 'date',
        ];
    }

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function reportedBy()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function handledBy()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function getOffenseTypeBadgeClass(): string
    {
        return $this->offense_type === 'major'
            ? 'bg-red-100 text-red-700'
            : 'bg-yellow-100 text-yellow-700';
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'pending'      => 'bg-yellow-100 text-yellow-700',
            'under_review' => 'bg-blue-100 text-blue-700',
            'resolved'     => 'bg-green-100 text-green-700',
            'escalated'    => 'bg-red-100 text-red-700',
            default        => 'bg-gray-100 text-gray-500',
        };
    }
}
