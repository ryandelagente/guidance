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

use App\Models\ClearanceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ClearanceStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ClearanceRequest $clearance) {}

    public function envelope(): Envelope
    {
        $status = ucwords(str_replace('_', ' ', $this->clearance->status));
        return new Envelope(subject: "Clearance Request Update: {$status} — CHMSU Guidance Office");
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.clearance.status-updated');
    }

    public function attachments(): array { return []; }
}
