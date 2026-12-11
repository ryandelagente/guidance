<?php
/**
 * =====================================================================
 *  Guidance Management System (GMS) for CHMSU
 *  ---------------------------------------------------------------------
 *  Copyright (c) 2026 Ryan Jison de la Gente. All Rights Reserved.
 *  Developed by Ryan Jison de la Gente.
 *
 *  Counseling Log (F.05-OGS-CHMSU) — a register of individual and group
 *  counseling for a given period, viewable on screen and printable.
 * =====================================================================
 */

namespace App\Http\Controllers;

use App\Models\CounselingSession;
use App\Models\GroupSession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CounselingLogController extends Controller
{
    /**
     * Gather the individual + group counseling rows for the filtered period.
     */
    protected function gather(Request $request): array
    {
        $from = $request->filled('from') ? Carbon::parse($request->from)->startOfDay() : now()->startOfMonth();
        $to   = $request->filled('to')   ? Carbon::parse($request->to)->endOfDay()     : now()->endOfMonth();
        $counselorId = $request->integer('counselor_id') ?: null;

        $user = $request->user();
        // Counselors see their own log; directors/admins may see everyone or filter.
        if (! ($user->isSuperAdmin() || $user->isGuidanceDirector())) {
            $counselorId = $user->id;
        }

        // --- Individual counseling ---
        $individual = CounselingSession::with(['studentProfile', 'counselor', 'appointment'])
            ->when($counselorId, fn ($q) => $q->where('counselor_id', $counselorId))
            ->whereBetween('created_at', [$from, $to])
            ->get()
            ->map(function ($s) {
                $date = $s->appointment?->appointment_date ?? $s->created_at;
                return (object) [
                    'date'      => $date instanceof Carbon ? $date : Carbon::parse($date),
                    'name'      => $s->studentProfile?->full_name ?? '—',
                    'course'    => trim(($s->studentProfile?->program ?? '') . ' ' . ($s->studentProfile?->year_level ?? '')) ?: '—',
                    'sex'       => ucfirst($s->studentProfile?->sex ?? ''),
                    'type'      => CounselingSession::COUNSELEE_TYPE_LABELS[$s->counselee_type] ?? 'Routine',
                    'referred_by' => $s->referred_by ?? '',
                    'problem'   => CounselingSession::CONCERN_LABELS[$s->presenting_concern] ?? '—',
                    'status'    => CounselingSession::STATUS_LOG_LABELS[$s->session_status] ?? ucfirst($s->session_status),
                    'counselor' => $s->counselor?->name ?? '—',
                ];
            })
            ->sortBy('date')->values();

        // --- Group counseling ---
        $group = GroupSession::with(['participants.studentProfile', 'counselor'])
            ->when($counselorId, fn ($q) => $q->where('counselor_id', $counselorId))
            ->whereBetween('session_date', [$from->toDateString(), $to->toDateString()])
            ->get()
            ->flatMap(function ($g) {
                return $g->participants->map(function ($p) use ($g) {
                    return (object) [
                        'date'      => Carbon::parse($g->session_date),
                        'name'      => $p->studentProfile?->full_name ?? '—',
                        'course'    => trim(($p->studentProfile?->program ?? '') . ' ' . ($p->studentProfile?->year_level ?? '')) ?: '—',
                        'sex'       => ucfirst($p->studentProfile?->sex ?? ''),
                        'type'      => 'Routine',
                        'referred_by' => '',
                        'problem'   => ucwords(str_replace('_', ' ', $g->focus)),
                        'status'    => $p->attendance === 'attended' ? 'Attended' : ucfirst($p->attendance),
                        'title'     => $g->title,
                        'counselor' => $g->counselor?->name ?? '—',
                    ];
                });
            })
            ->sortBy('date')->values();

        return [$individual, $group, $from, $to, $counselorId];
    }

    public function index(Request $request)
    {
        [$individual, $group, $from, $to, $counselorId] = $this->gather($request);

        $counselors = ($request->user()->isSuperAdmin() || $request->user()->isGuidanceDirector())
            ? User::whereIn('role', ['guidance_counselor', 'guidance_director', 'super_admin'])->orderBy('name')->get(['id', 'name'])
            : collect();

        return view('counseling-log.index', compact('individual', 'group', 'from', 'to', 'counselorId', 'counselors'));
    }

    public function print(Request $request)
    {
        [$individual, $group, $from, $to, $counselorId] = $this->gather($request);

        $counselorName = $counselorId ? (User::find($counselorId)?->name ?? '') : 'All Counselors';

        \App\Models\AuditLog::record(
            action: 'export',
            description: "Generated Counseling Log (F.05) PDF for {$from->format('M j')}–{$to->format('M j, Y')}",
        );

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('counseling-log.pdf', compact('individual', 'group', 'from', 'to', 'counselorName'))
            ->setPaper('a4', 'landscape')
            ->setOption('defaultFont', 'DejaVu Sans');

        return $pdf->download('F05-Counseling-Log-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.pdf');
    }
}
