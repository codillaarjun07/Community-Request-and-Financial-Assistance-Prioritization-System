<!doctype html>
<html><head><meta charset="utf-8"><title>Distribution Release Report</title><style>body{font-family:Arial,sans-serif}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:8px;text-align:left}th{background:#f3f4f6}@media print{button{display:none}}</style></head>
<body>
<h1>Distribution Release Report</h1>
<button onclick="window.print()">Print</button>
<table><thead><tr><th>Beneficiary</th><th>Allotment</th><th>Barangay</th><th>Classification</th><th>Status</th><th>Released Amount</th></tr></thead><tbody>
@foreach($distributions as $distribution)
    <tr><td>{{ $distribution->beneficiary->masterList->full_name }}</td><td>{{ $distribution->allotment->project_name }}</td><td>{{ $distribution->beneficiary->masterList->barangay }}</td><td>{{ $distribution->beneficiary->masterList->classification?->name ?? 'N/A' }}</td><td>{{ $distribution->release_status }}</td><td>PHP {{ number_format($distribution->released_amount, 2) }}</td></tr>
@endforeach
</tbody></table>
</body></html>
