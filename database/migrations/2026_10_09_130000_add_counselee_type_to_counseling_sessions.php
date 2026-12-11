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
 *  Adds the two fields the official Counseling Log (F.05-OGS-CHMSU)
 *  needs that the base counseling_sessions table did not carry:
 *  Type of Counselee (Walk-in / Routine / Referred) and Referred By.
 *  Additive only.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('counseling_sessions', function (Blueprint $table) {
            $table->enum('counselee_type', ['walk_in', 'routine', 'referred'])
                  ->default('routine')->after('presenting_concern');
            $table->string('referred_by')->nullable()->after('counselee_type'); // for referral cases
        });
    }

    public function down(): void
    {
        Schema::table('counseling_sessions', function (Blueprint $table) {
            $table->dropColumn(['counselee_type', 'referred_by']);
        });
    }
};
