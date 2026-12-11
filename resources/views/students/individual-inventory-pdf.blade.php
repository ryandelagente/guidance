{{--
 =====================================================================
  Guidance Management System (GMS) for CHMSU
  ---------------------------------------------------------------------
  Copyright (c) 2026 Ryan Jison de la Gente. All Rights Reserved.
  Developed by Ryan Jison de la Gente.

  Printable Student's Individual Inventory — F.11-OGS-CHMSU (Rev. 1)
 =====================================================================
--}}
@php
    $v = fn($x) => ($x === null || $x === '') ? '—' : e($x);
    $yn = fn($b) => is_null($b) ? '—' : ($b ? 'Yes' : 'No');
    $chk = fn($b) => $b ? '[ X ]' : '[ &nbsp; ]';
    $title = fn($s) => $s ? \Illuminate\Support\Str::of($s)->replace('_',' ')->title() : '—';
    $edu = $student->educationalBackgrounds->keyBy('level');
    $levels = ['college'=>'College','vocational'=>'Vocational','senior_high'=>'Senior High School','junior_high'=>'Junior High School','elementary'=>'Elementary'];
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Individual Inventory — {{ $student->full_name }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9pt; color: #111; }
        @page { size: A4 portrait; margin: 12mm 12mm 14mm 12mm; }
        .head-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        .head-table td { border: 1px solid #333; padding: 4px 6px; vertical-align: top; }
        .doc-title { text-align: center; font-size: 12pt; font-weight: bold; }
        .doc-sub { text-align: center; font-size: 8.5pt; color: #444; }
        .doc-code td { font-size: 8pt; }
        h2 { font-size: 9pt; color: #fff; background: #1a3a5c; padding: 3px 8px; margin: 10px 0 4px; letter-spacing: .5px; }
        table.grid { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        table.grid td { padding: 2.5px 5px; vertical-align: top; }
        .lbl { color: #555; }
        .val { font-weight: 600; }
        table.box { width: 100%; border-collapse: collapse; margin-bottom: 4px; font-size: 8.5pt; }
        table.box th { background: #1a3a5c; color: #fff; padding: 3px 5px; text-align: left; font-size: 8pt; }
        table.box td { padding: 2.5px 5px; border: 1px solid #d5dde5; }
        .muted { color: #666; font-size: 8pt; }
        .sig-line { border-top: 1px solid #333; width: 80%; margin: 26px auto 2px; text-align: center; padding-top: 2px; }
        .intro { font-size: 8pt; color: #444; border: 1px solid #ccc; padding: 5px 7px; margin-bottom: 8px; }
    </style>
</head>
<body>
    <table class="head-table">
        <tr>
            <td style="width:70%">
                <div class="doc-title">STUDENT'S INDIVIDUAL INVENTORY</div>
                <div class="doc-sub">(New Students) &middot; Carlos Hilado Memorial State University — Office of Guidance Services</div>
            </td>
            <td class="doc-code" style="width:30%">
                Document Code: F.11-OGS-CHMSU<br>
                Revision No.: 1<br>
                Effective Date: July 03, 2026<br>
                Generated: {{ now()->format('M j, Y') }}
            </td>
        </tr>
    </table>

    <div class="intro">
        GENERAL INSTRUCTION: All information is kept confidential and used only for guidance and counseling purposes,
        in accordance with the Data Privacy Act of 2012.
    </div>

    <h2>I. PERSONAL INFORMATION</h2>
    <table class="grid">
        <tr>
            <td class="lbl" style="width:16%">Name</td><td class="val" style="width:50%">{!! $v($student->full_name) !!}</td>
            <td class="lbl" style="width:16%">Student No.</td><td class="val" style="width:18%">{!! $v($student->student_id_number) !!}</td>
        </tr>
        <tr>
            <td class="lbl">Course / Yr &amp; Sec</td><td class="val">{!! $v($student->program) !!} {{ $student->year_level }}</td>
            <td class="lbl">Type of Student</td><td class="val">{!! $title($student->enrollment_type) !!}</td>
        </tr>
        <tr>
            <td class="lbl">Date of Birth</td><td class="val">{{ $student->date_of_birth?->format('F j, Y') ?? '—' }} ({{ $student->age ?? '—' }})</td>
            <td class="lbl">Place of Birth</td><td class="val">{!! $v($student->place_of_birth) !!}</td>
        </tr>
        <tr>
            <td class="lbl">Sex</td><td class="val">{!! $v(ucfirst($student->sex ?? '')) !!}</td>
            <td class="lbl">Sexual Orientation</td><td class="val">{!! $title($student->sexual_orientation) !!}{{ $student->sexual_orientation_other ? ' ('.$student->sexual_orientation_other.')' : '' }}</td>
        </tr>
        <tr>
            <td class="lbl">Civil Status</td><td class="val">{!! $v($student->civil_status) !!}</td>
            <td class="lbl">Religion</td><td class="val">{!! $v($student->religion) !!}</td>
        </tr>
        <tr>
            <td class="lbl">Height / Weight</td><td class="val">{{ $student->height_cm ? $student->height_cm.' cm' : '—' }} / {{ $student->weight_kg ? $student->weight_kg.' kg' : '—' }}</td>
            <td class="lbl">Nationality</td><td class="val">{!! $v($student->nationality) !!}</td>
        </tr>
        <tr>
            <td class="lbl">Contact No.</td><td class="val">{!! $v($student->contact_number) !!}</td>
            <td class="lbl">E-mail</td><td class="val">{!! $v($student->email_address) !!}</td>
        </tr>
        <tr><td class="lbl">Home Address</td><td class="val" colspan="3">{!! $v($student->home_address) !!}</td></tr>
        <tr><td class="lbl">Current Address</td><td class="val" colspan="3">{!! $v($student->current_address) !!}</td></tr>
        <tr>
            <td class="lbl">Last School Attended</td><td class="val">{!! $v($student->last_school_attended) !!}</td>
            <td class="lbl">General Average</td><td class="val">{!! $v($student->general_average) !!}</td>
        </tr>
        <tr>
            <td class="lbl">Strand / Course</td><td class="val">{!! $v($student->strand_course) !!}</td>
            <td class="lbl">Scholarship</td><td class="val">{!! $v($student->scholarship) !!}</td>
        </tr>
    </table>

    <h2>II. EDUCATIONAL BACKGROUND</h2>
    <table class="box">
        <thead><tr><th>Level</th><th>School</th><th>Year Covered</th><th>Public/Private</th><th>Honor Received</th></tr></thead>
        <tbody>
        @foreach($levels as $key => $name)
            @php $r = $edu->get($key); @endphp
            <tr>
                <td>{{ $name }}</td><td>{!! $v($r?->school) !!}</td><td>{!! $v($r?->year_covered) !!}</td>
                <td>{!! $v($r?->school_ownership) !!}</td><td>{!! $v($r?->honor_received) !!}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <h2>III. HOME &amp; FAMILY BACKGROUND</h2>
    <table class="box">
        <thead><tr><th style="width:22%">&nbsp;</th><th>Father</th><th>Mother</th></tr></thead>
        <tbody>
            <tr><td class="lbl">Name</td><td>{!! $v($student->father_name) !!}</td><td>{!! $v($student->mother_name) !!}</td></tr>
            <tr><td class="lbl">Age</td><td>{!! $v($student->father_age) !!}</td><td>{!! $v($student->mother_age) !!}</td></tr>
            <tr><td class="lbl">Contact No.</td><td>{!! $v($student->father_contact) !!}</td><td>{!! $v($student->mother_contact) !!}</td></tr>
            <tr><td class="lbl">Birthplace</td><td>{!! $v($student->father_birthplace) !!}</td><td>{!! $v($student->mother_birthplace) !!}</td></tr>
            <tr><td class="lbl">Nationality</td><td>{!! $v($student->father_nationality) !!}</td><td>{!! $v($student->mother_nationality) !!}</td></tr>
            <tr><td class="lbl">Religion</td><td>{!! $v($student->father_religion) !!}</td><td>{!! $v($student->mother_religion) !!}</td></tr>
            <tr><td class="lbl">Living / Deceased</td><td>{{ $student->father_is_deceased ? 'Deceased' : 'Living' }}</td><td>{{ $student->mother_is_deceased ? 'Deceased' : 'Living' }}</td></tr>
            <tr><td class="lbl">Educational Attainment</td><td>{!! $v($student->father_educational_attainment) !!}</td><td>{!! $v($student->mother_educational_attainment) !!}</td></tr>
            <tr><td class="lbl">Occupation</td><td>{!! $v($student->father_occupation) !!}</td><td>{!! $v($student->mother_occupation) !!}</td></tr>
        </tbody>
    </table>
    <table class="grid">
        <tr>
            <td class="lbl" style="width:22%">Siblings (eldest→youngest)</td>
            <td class="val">{{ $student->siblings->count() ? $student->siblings->map(fn($s)=>$s->name.' ('.ucfirst($s->sex ?: '—').')')->implode(', ') : '—' }}</td>
        </tr>
        <tr>
            <td class="lbl">Parents' Relationship</td><td class="val">{!! $title($student->parents_marital_relationship) !!}</td>
        </tr>
        <tr>
            <td class="lbl">Birth Order</td><td class="val">{!! $v($student->birth_order) !!} &nbsp;&nbsp; | &nbsp;&nbsp; Siblings employed: {!! $v($student->siblings_employed_count) !!}</td>
        </tr>
        <tr>
            <td class="lbl">Who finances schooling</td><td class="val">{!! $title($student->who_finances_schooling) !!} &nbsp;&nbsp; | &nbsp;&nbsp; Weekly allowance: {!! $v($student->weekly_allowance) !!}</td>
        </tr>
        <tr>
            <td class="lbl">Monthly Family Income</td><td class="val">{!! $v($student->monthly_family_income) !!}</td>
        </tr>
        <tr>
            <td class="lbl">Nature of Residence</td><td class="val">{!! $title($student->residence_type) !!}{{ $student->residence_other ? ' ('.$student->residence_other.')' : '' }}</td>
        </tr>
    </table>

    <h2>IV. EQUITY TARGET GROUP AFFILIATION</h2>
    <table class="grid">
        <tr>
            <td style="width:33%">{!! $chk($student->is_pwd) !!} PWD</td>
            <td style="width:33%">{!! $chk($student->is_ip) !!} Indigenous People</td>
            <td style="width:34%">{!! $chk($student->is_4ps) !!} 4Ps Beneficiary</td>
        </tr>
        <tr>
            <td>{!! $chk($student->is_solo_parent) !!} Solo Parent</td>
            <td>{!! $chk($student->is_child_of_solo_parent) !!} Child of Solo Parent</td>
            <td>{!! $chk($student->is_orphan) !!} Orphan</td>
        </tr>
        <tr>
            <td>{!! $chk($student->is_first_generation) !!} First Generation</td>
            <td>{!! $chk($student->is_child_of_rebel_returnee) !!} Child of Rebel Returnee</td>
            <td>{!! $chk($student->is_child_of_farmer_fisherfolk) !!} Farmer/Fisherfolk</td>
        </tr>
        <tr>
            <td>{!! $chk($student->is_gida) !!} Residing in GIDA</td>
            <td>{!! $chk($student->income_below_10k) !!} Income below 10k/mo</td>
            <td></td>
        </tr>
    </table>
    @if($student->equity_proof_notes)
        <div class="muted">Proof notes: {{ $student->equity_proof_notes }}</div>
    @endif

    <h2>V. CONCERNS</h2>
    <table class="grid">
        <tr><td class="lbl" style="width:75%">Willing to discuss concerns with Guidance Counselor?</td><td class="val">{{ $yn($student->willing_to_discuss_concerns) }}</td></tr>
        <tr><td class="lbl">Currently experiencing a concern the Guidance Office should know?</td><td class="val">{{ $yn($student->has_current_concern) }}</td></tr>
        <tr><td class="lbl">Consulted a Medical Doctor / Psychologist / Psychiatrist?</td><td class="val">{{ $yn($student->consulted_professional) }}</td></tr>
        @if($student->consulted_professional_details)
        <tr><td class="lbl">If yes, concern consulted for:</td><td class="val">{{ $student->consulted_professional_details }}</td></tr>
        @endif
    </table>

    <h2>VI. REMARKS (Guidance Counselor only)</h2>
    <table class="grid"><tr><td class="val" style="min-height:30px">{!! $v($student->counselor_remarks) !!}</td></tr></table>

    <div style="margin-top:10px; font-size:8pt; color:#444;">
        I hereby certify that the information provided above is true and correct, and I authorize the University Guidance
        Office to collect, process, use, and maintain my information for legitimate educational, guidance, and counseling
        purposes, in accordance with the University Data Privacy Policy and applicable data privacy laws.
        @if($student->data_privacy_consent)
            <strong>&nbsp;[ Consent given{{ $student->data_privacy_consented_at ? ' on '.$student->data_privacy_consented_at->format('M j, Y') : '' }} ]</strong>
        @endif
    </div>

    <div class="sig-line">
        {{ $student->inventory_signature_name ?: $student->full_name }}<br>
        <span class="muted">Signature over Printed Name{{ $student->inventory_signed_date ? ' — '.$student->inventory_signed_date->format('M j, Y') : '' }}</span>
    </div>
</body>
</html>
