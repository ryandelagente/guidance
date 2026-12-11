<?php
/**
 * =====================================================================
 *  Guidance Management System (GMS) for CHMSU
 *  ---------------------------------------------------------------------
 *  Copyright (c) 2026 Ryan Jison de la Gente. All Rights Reserved.
 *  Developed by Ryan Jison de la Gente.
 * =====================================================================
 *
 *  Marks a feature as disabled: its route names stay registered (so
 *  route() links elsewhere never error), but every request to the
 *  endpoint returns 404. Used to retire the Disciplinary Records and
 *  Good Moral Certificates modules while keeping the codebase intact.
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class FeatureDisabled
{
    public function handle(Request $request, Closure $next)
    {
        abort(404);
    }
}
