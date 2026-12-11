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

class ActionPlanMilestone extends Model
{
    protected $fillable = [
        'action_plan_id', 'description', 'target_date',
        'completed_at', 'notes', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'target_date'  => 'date',
            'completed_at' => 'date',
        ];
    }

    public function actionPlan()
    {
        return $this->belongsTo(ActionPlan::class);
    }

    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    public function isOverdue(): bool
    {
        return !$this->isCompleted() && $this->target_date && $this->target_date->isPast();
    }
}
