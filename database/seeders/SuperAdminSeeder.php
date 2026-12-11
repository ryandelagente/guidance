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

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email    = env('SUPER_ADMIN_EMAIL', 'admin@chmsu.edu.ph');
        $password = env('SUPER_ADMIN_PASSWORD');

        // No password in env: generate one and surface it once via the seeder output.
        $generated = false;
        if (blank($password)) {
            $password  = Str::password(20, true, true, true, false);
            $generated = true;
        }

        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name'      => 'System Administrator',
                'password'  => bcrypt($password),
                'role'      => 'super_admin',
                'is_active' => true,
            ]
        );

        if ($generated && $admin->wasRecentlyCreated) {
            $this->command?->warn("Super admin created with a generated password:");
            $this->command?->warn("  email:    {$email}");
            $this->command?->warn("  password: {$password}");
            $this->command?->warn("Store it now — it will not be shown again. Set SUPER_ADMIN_PASSWORD in .env to control this on next run.");
        }
    }
}
