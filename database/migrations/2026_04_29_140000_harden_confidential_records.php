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

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Widen conversations.subject so AES-encrypted ciphertext fits.
        //    A 200-char plaintext encrypts to ~600+ bytes once IV, MAC, and base64
        //    framing are applied — VARCHAR(200) silently truncates and corrupts.
        Schema::table('conversations', function (Blueprint $table) {
            $table->text('subject')->nullable()->change();
        });

        // 2. Preserve referral audit trail when a faculty user is removed.
        Schema::table('referrals', function (Blueprint $table) {
            $table->dropForeign(['referred_by']);
            $table->foreignId('referred_by')->nullable()->change();
            $table->foreign('referred_by')->references('id')->on('users')->nullOnDelete();
            $table->softDeletes();
        });

        // 3. Same protection for disciplinary records.
        Schema::table('disciplinary_records', function (Blueprint $table) {
            $table->dropForeign(['reported_by']);
            $table->foreignId('reported_by')->nullable()->change();
            $table->foreign('reported_by')->references('id')->on('users')->nullOnDelete();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('disciplinary_records', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropForeign(['reported_by']);
            $table->foreignId('reported_by')->nullable(false)->change();
            $table->foreign('reported_by')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('referrals', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropForeign(['referred_by']);
            $table->foreignId('referred_by')->nullable(false)->change();
            $table->foreign('referred_by')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->string('subject', 200)->nullable()->change();
        });
    }
};
