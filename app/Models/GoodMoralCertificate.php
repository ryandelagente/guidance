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

class GoodMoralCertificate extends Model
{
    use LogsActivity;

    protected $fillable = [
        'student_profile_id', 'issued_by', 'clearance_request_id',
        'certificate_number', 'purpose', 'validity_months',
        'issued_at', 'is_revoked', 'revoked_reason',
    ];

    protected function casts(): array
    {
        return [
            'issued_at'  => 'datetime',
            'is_revoked' => 'boolean',
        ];
    }

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function issuedBy()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function clearanceRequest()
    {
        return $this->belongsTo(ClearanceRequest::class);
    }

    public function expiresAt(): \Carbon\Carbon
    {
        return $this->issued_at->addMonths($this->validity_months);
    }

    public function isExpired(): bool
    {
        return $this->expiresAt()->isPast();
    }

    public static function generateNumber(): string
    {
        $latest = static::latest()->first();
        $seq    = $latest ? ((int) substr($latest->certificate_number, -5)) + 1 : 1;
        return 'GMC-' . date('Y') . '-' . str_pad($seq, 5, '0', STR_PAD_LEFT);
    }
}
