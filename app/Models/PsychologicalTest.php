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

class PsychologicalTest extends Model
{
    protected $fillable = [
        'name', 'test_type', 'category', 'description',
        'total_items', 'publisher', 'edition_year', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function schedules()
    {
        return $this->hasMany(TestSchedule::class);
    }

    public function results()
    {
        return $this->hasMany(TestResult::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->test_type) {
            'iq'             => 'IQ / Intelligence',
            'personality'    => 'Personality',
            'career_aptitude'=> 'Career Aptitude',
            'interest'       => 'Interest Inventory',
            'mental_health'  => 'Mental Health',
            default          => 'Other',
        };
    }
}
