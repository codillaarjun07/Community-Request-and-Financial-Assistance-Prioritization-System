<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Distribution Release Report</title>
    <style>
        body{font-family:Arial,sans-serif;color:#111827;margin:28px}
        h1{margin:0 0 6px;font-size:26px}
        .muted{color:#6b7280;margin:0 0 18px}
        .meta{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin:18px 0}
        .meta div{border:1px solid #ddd;border-radius:6px;padding:10px}
        .meta span{display:block;color:#6b7280;font-size:12px;text-transform:uppercase;font-weight:bold}
        .meta strong{display:block;margin-top:4px}
        table{width:100%;border-collapse:collapse;margin-top:16px}
        th,td{border:1px solid #ddd;padding:8px;text-align:left;font-size:13px}
        th{background:#f3f4f6}
        button{padding:9px 14px;border:0;border-radius:6px;background:#14213D;color:#fff;font-weight:bold;cursor:pointer}
        @media print{button{display:none}body{margin:0}.meta div{break-inside:avoid}}
    </style>
</head>
<body>
<h1>Distribution Release Report</h1>
<p class="muted">{{ $allotment ? $allotment->project_name : 'All allotments' }} • Generated {{ now()->format('M d, Y h:i A') }}</p>
<button onclick="window.print()">Print Report</button>

<section class="meta">
    <div><span>Total Records</span><strong>{{ $distributions->count() }}</strong></div>
    <div><span>Released Records</span><strong>{{ $distributions->where('release_status', 'Released')->count() }}</strong></div>
    <div><span>Total Released</span><strong>PHP {{ number_format((float) $distributions->where('release_status', 'Released')->sum('released_amount'), 2) }}</strong></div>
</section>

<table>
    <thead>
        <tr>
            <th>Barcode</th>
            <th>Beneficiary</th>
            <th>Allotment</th>
            <th>Barangay</th>
            <th>Classification</th>
            <th>Status</th>
            <th>Released Amount</th>
            <th>Released At</th>
        </tr>
    </thead>
    <tbody>
    @forelse($distributions as $distribution)
        <tr>
            <td>DIST-{{ str_pad((string) $distribution->id, 6, '0', STR_PAD_LEFT) }}</td>
            <td>{{ $distribution->beneficiary->masterList->full_name }}</td>
            <td>{{ $distribution->allotment->project_name }}</td>
            <td>{{ $distribution->beneficiary->masterList->barangay }}</td>
            <td>{{ $distribution->beneficiary->masterList->classification?->name ?? 'N/A' }}</td>
            <td>{{ $distribution->release_status }}</td>
            <td>PHP {{ number_format((float) $distribution->released_amount, 2) }}</td>
            <td>{{ $distribution->released_at?->format('M d, Y h:i A') ?? 'N/A' }}</td>
        </tr>
    @empty
        <tr><td colspan="8">No distribution records found.</td></tr>
    @endforelse
    </tbody>
</table>
</body>
</html>
