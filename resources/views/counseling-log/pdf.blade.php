{{--
 =====================================================================
  Guidance Management System (GMS) for CHMSU
  Printable Counseling Log — F.05-OGS-CHMSU (Rev. 0)
 =====================================================================
--}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Counseling Log</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 8pt; color: #111; }
        @page { size: A4 landscape; margin: 10mm; }
        .head-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        .head-table td { border: 1px solid #333; padding: 4px 6px; vertical-align: top; }
        .doc-title { text-align: center; font-size: 12pt; font-weight: bold; }
        .doc-sub { text-align: center; font-size: 8pt; color: #444; }
        .doc-code td { font-size: 7.5pt; }
        .meta { font-size: 8pt; color: #333; margin: 4px 0 6px; }
        h2 { font-size: 8.5pt; background: #1a3a5c; color: #fff; padding: 3px 7px; margin: 8px 0 3px; }
        table.log { width: 100%; border-collapse: collapse; }
        table.log th { background: #1a3a5c; color: #fff; padding: 3px 4px; font-size: 7.5pt; text-align: left; border: 1px solid #1a3a5c; }
        table.log td { padding: 3px 4px; border: 1px solid #bbb; font-size: 7.5pt; vertical-align: top; }
        table.log tr:nth-child(even) td { background: #f5f7fa; }
        .empty { text-align: center; color: #888; padding: 8px; }
        .legend { font-size: 7pt; color: #555; margin-top: 4px; }
        .sign { margin-top: 24px; font-size: 8pt; }
        .sign .line { border-top: 1px solid #333; width: 260px; margin-top: 22px; padding-top: 2px; }
    </style>
</head>
<body>
    <table class="head-table">
        <tr>
            <td style="width:72%">
                <div class="doc-title">COUNSELING LOG</div>
                <div class="doc-sub">Carlos Hilado Memorial State University — Office of Guidance Services</div>
            </td>
            <td class="doc-code" style="width:28%">
                Document Code: F.05-OGS-CHMSU<br>
                Revision No.: 0<br>
                Effective Date: July 15, 2024<br>
                Generated: {{ now()->format('M j, Y') }}
            </td>
        </tr>
    </table>

    <div class="meta">
        <strong>Period:</strong> {{ $from->format('F j, Y') }} – {{ $to->format('F j, Y') }}
        &nbsp;&nbsp;|&nbsp;&nbsp; <strong>Counselor:</strong> {{ $counselorName }}
    </div>

    <h2>I. INDIVIDUAL COUNSELING</h2>
    <table class="log">
        <thead><tr>
            <th style="width:4%">No.</th><th style="width:9%">Date</th><th style="width:20%">Name of Counselee</th>
            <th style="width:12%">Course/Yr/Sec</th><th style="width:5%">Sex</th><th style="width:9%">Type of Counselee</th>
            <th style="width:13%">Referred By</th><th style="width:15%">Problem Category</th><th>Status</th>
        </tr></thead>
        <tbody>
        @forelse($individual as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td><td>{{ $r->date->format('m/d/Y') }}</td><td>{{ $r->name }}</td>
                <td>{{ $r->course }}</td><td>{{ $r->sex ?: '—' }}</td><td>{{ $r->type }}</td>
                <td>{{ $r->referred_by ?: '—' }}</td><td>{{ $r->problem }}</td><td>{{ $r->status }}</td>
            </tr>
        @empty
            <tr><td colspan="9" class="empty">No individual counseling records for this period.</td></tr>
        @endforelse
        </tbody>
    </table>

    <h2>II. GROUP COUNSELING</h2>
    <table class="log">
        <thead><tr>
            <th style="width:4%">No.</th><th style="width:9%">Date</th><th style="width:22%">Name of Counselee</th>
            <th style="width:13%">Course/Yr/Sec</th><th style="width:5%">Sex</th><th style="width:20%">Session</th>
            <th style="width:15%">Problem Category</th><th>Status</th>
        </tr></thead>
        <tbody>
        @forelse($group as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td><td>{{ $r->date->format('m/d/Y') }}</td><td>{{ $r->name }}</td>
                <td>{{ $r->course }}</td><td>{{ $r->sex ?: '—' }}</td><td>{{ $r->title }}</td>
                <td>{{ $r->problem }}</td><td>{{ $r->status }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="empty">No group counseling records for this period.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="legend">
        <strong>Type of Counselee:</strong> Walk-in, Routine, Referred &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Status:</strong> Follow-up, For Referral, Terminated &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Problem/Category:</strong> Academics, Career/Placement, Disciplinary, Drugs/Alcohol, Family, Personal-Social, School Adjustment, Spiritual, etc.
    </div>

    <div class="sign">
        <div class="line">Signature Over Printed Name of Guidance Counselor</div>
    </div>
</body>
</html>
