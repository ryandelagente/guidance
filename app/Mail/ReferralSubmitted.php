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

namespace App\Mail;

use App\Models\Referral;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReferralSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Referral $referral) {}

    public function envelope(): Envelope
    {
        $urgency = strtoupper($this->referral->urgency);
        $student = $this->referral->studentProfile->full_name ?? 'a student';
        return new Envelope(subject: "[{$urgency}] New Referral: {$student} — CHMSU Guidance");
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.referrals.submitted');
    }

    public function attachments(): array { return []; }
}
