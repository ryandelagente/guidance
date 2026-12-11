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

class ExitSurveyQuestion extends Model
{
    protected $fillable = [
        'question_text', 'question_type', 'options',
        'is_required', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'options'     => 'array',
            'is_required' => 'boolean',
            'is_active'   => 'boolean',
        ];
    }

    public function responses()
    {
        return $this->hasMany(ExitSurveyResponse::class);
    }
}
