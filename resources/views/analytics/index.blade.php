@extends('layouts.admin')
@section('title', 'Analytics')
@section('content')
<style>
    .analytics-hero{display:grid;grid-template-columns:minmax(0,1fr) 330px;gap:18px;margin-bottom:20px}
    .analytics-summary{background:linear-gradient(135deg,#0B1F5C,#1746A2 54%,#18A957);color:#fff;border-radius:8px;padding:28px;box-shadow:0 20px 50px rgba(15,31,92,.14)}
    .analytics-summary h2{font-size:28px;margin:0 0 8px}.analytics-summary p{margin:0;color:rgba(255,255,255,.78);max-width:740px}
    .progress-panel{background:#fff;border:1px solid var(--border);border-radius:8px;padding:22px;box-shadow:var(--shadow)}
    .progress-ring{position:relative;width:128px;height:128px;border-radius:999px;margin:6px auto 16px;background:conic-gradient(var(--accent) calc(var(--progress) * 1%), #EAF1FA 0);display:grid;place-items:center}
    .progress-ring::before{content:"";width:92px;height:92px;border-radius:999px;background:#fff;position:absolute}.progress-ring strong{position:relative;font-size:26px;color:var(--primary-deep)}
    .insight-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:20px}.insight-card{background:#fff;border:1px solid var(--border);border-radius:8px;padding:18px;box-shadow:0 12px 28px rgba(15,31,92,.06)}
    .insight-card span{display:block;color:var(--muted);font-size:12px;font-weight:700;text-transform:uppercase}.insight-card strong{display:block;font-size:22px;color:var(--primary-deep);margin:6px 0}.insight-card p{margin:0;color:var(--muted);font-size:13px}
    .chart-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.chart-card h3{margin:0 0 4px;color:var(--primary-deep)}.chart-card p{margin:0 0 14px;color:var(--muted);font-size:13px}.chart-tall{height:310px}.chart-wide{grid-column:span 2}
    .chart-legend{display:flex;gap:10px;flex-wrap:wrap;margin-top:10px}.legend-item{display:inline-flex;align-items:center;gap:6px;color:var(--muted);font-size:12px}.legend-dot{width:10px;height:10px;border-radius:999px;display:inline-block}
    @media(max-width:980px){.analytics-hero,.insight-grid,.chart-grid{grid-template-columns:1fr}.chart-wide{grid-column:span 1}}
</style>
<x-page-header title="Analytics" subtitle="Reports, KPIs, and operational insights for assistance delivery.">
    <x-slot:action>
        <a class="btn btn-outline" href="{{ route('dashboard') }}">Back to Dashboard</a>
    </x-slot:action>
</x-page-header>
<div class="analytics-hero">
    <div class="analytics-summary">
        <h2>Financial assistance overview</h2>
        <p>Track application movement, beneficiary coverage, release status, and budget utilization without mixing analytics into the dashboard navigation hub.</p>
    </div>
    <div class="progress-panel">
        <div class="progress-ring" style="--progress: {{ $budgetUtilization }}"><strong>{{ $budgetUtilization }}%</strong></div>
        <strong>Budget utilization</strong>
        <p class="muted">PHP {{ number_format($releasedAssistance, 2) }} released from PHP {{ number_format($totalBudget, 2) }} total allotments.</p>
    </div>
</div>
<div class="stats">
    <x-stat-card label="Total Allotment Budget" value="PHP {{ number_format($totalBudget, 2) }}" />
    <x-stat-card label="Released Assistance" value="PHP {{ number_format($releasedAssistance, 2) }}" />
    <x-stat-card label="Total Beneficiaries" :value="$totalBeneficiaries" />
    <x-stat-card label="Total Projects" :value="$totalProjects" />
    <x-stat-card label="Pending Applications" :value="$pendingApplications" />
    <x-stat-card label="Approved Applications" :value="$approvedApplications" />
    <x-stat-card label="Rejected Applications" :value="$rejectedApplications" />
    <x-stat-card label="Pending Releases" :value="$pendingReleases" />
</div>
<div class="insight-grid" style="margin-top:20px">
    <div class="insight-card">
        <span>Approval rate</span>
        <strong>{{ $approvalRate }}%</strong>
        <p>{{ $approvedApplications }} approved applications from the current seeded application pool.</p>
    </div>
    <div class="insight-card">
        <span>Release attention</span>
        <strong>{{ $forVerificationReleases }}</strong>
        <p>Distribution records are marked for verification and need staff follow-up.</p>
    </div>
    <div class="insight-card">
        <span>Program coverage</span>
        <strong>{{ $masterListCount }}</strong>
        <p>Approved people are listed in the Master List across {{ $classificationCount }} classifications.</p>
    </div>
</div>
<div class="chart-grid">
    <div class="card chart-card">
        <h3>Applications by Status</h3>
        <p>Current review pipeline for submitted applications.</p>
        <canvas class="chart chart-tall" data-chart-type="donut" data-chart='@json($applicationsByStatus)'></canvas>
    </div>
    <div class="card chart-card">
        <h3>Distribution Release Status</h3>
        <p>Release readiness and completed assistance payouts.</p>
        <canvas class="chart chart-tall" data-chart-type="bar" data-chart='@json($distributionByStatus)'></canvas>
    </div>
    <div class="card chart-card">
        <h3>Beneficiaries by Barangay</h3>
        <p>Barangay-level coverage from selected beneficiaries.</p>
        <canvas class="chart chart-tall" data-chart-type="horizontal" data-chart='@json($beneficiariesByBarangay)'></canvas>
    </div>
    <div class="card chart-card">
        <h3>Applications by Classification</h3>
        <p>Demand distribution by applicant classification.</p>
        <canvas class="chart chart-tall" data-chart-type="bar" data-chart='@json($applicationsByClassification)'></canvas>
    </div>
    <div class="card chart-card chart-wide">
        <h3>Budget by Department</h3>
        <p>Allotment budget ownership by department.</p>
        <canvas class="chart chart-tall" data-chart-type="horizontal" data-chart='@json($budgetByDepartment)'></canvas>
    </div>
    <div class="card chart-card chart-wide">
        <h3>Application Submissions Over Time</h3>
        <p>Monthly application volume based on recorded submissions.</p>
        <canvas class="chart chart-tall" data-chart-type="line" data-chart='@json($applicationsByMonth)'></canvas>
    </div>
</div>
@endsection
@section('scripts')
<script>
const palette = ['#1746A2', '#18A957', '#F59E0B', '#EF476F', '#14B8A6', '#8B5CF6', '#64748B'];

function setupCanvas(canvas) {
    const ratio = window.devicePixelRatio || 1;
    const width = Math.max(canvas.clientWidth, 260);
    const height = Math.max(canvas.clientHeight, 220);
    canvas.width = width * ratio;
    canvas.height = height * ratio;
    const ctx = canvas.getContext('2d');
    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
    ctx.clearRect(0, 0, width, height);
    return {ctx, width, height};
}

function chartData(canvas) {
    const data = JSON.parse(canvas.dataset.chart || '{}');
    return {
        labels: Object.keys(data),
        values: Object.values(data).map((value) => Number(value) || 0)
    };
}

function drawNoData(ctx, width, height) {
    ctx.fillStyle = '#7B8799';
    ctx.font = '14px Poppins, Arial';
    ctx.textAlign = 'center';
    ctx.fillText('No data available', width / 2, height / 2);
}

function drawBar(canvas) {
    const {ctx, width, height} = setupCanvas(canvas);
    const {labels, values} = chartData(canvas);
    if (!labels.length) return drawNoData(ctx, width, height);
    const max = Math.max(...values, 1);
    const left = 34;
    const bottom = height - 36;
    const plotHeight = height - 70;
    const slot = (width - left - 20) / labels.length;
    ctx.strokeStyle = '#E8EEF8';
    ctx.lineWidth = 1;
    for (let i = 0; i < 4; i++) {
        const y = 20 + (plotHeight / 3) * i;
        ctx.beginPath(); ctx.moveTo(left, y); ctx.lineTo(width - 12, y); ctx.stroke();
    }
    labels.forEach((label, index) => {
        const barHeight = (values[index] / max) * (plotHeight - 8);
        const x = left + index * slot + 10;
        const y = bottom - barHeight;
        ctx.fillStyle = palette[index % palette.length];
        ctx.fillRect(x, y, Math.max(slot - 20, 18), barHeight);
        ctx.fillStyle = '#14213D';
        ctx.font = '12px Poppins, Arial';
        ctx.textAlign = 'center';
        ctx.fillText(values[index], x + Math.max(slot - 20, 18) / 2, y - 7);
        ctx.fillStyle = '#7B8799';
        ctx.fillText(label.slice(0, 14), x + Math.max(slot - 20, 18) / 2, height - 12);
    });
}

function drawHorizontal(canvas) {
    const {ctx, width, height} = setupCanvas(canvas);
    const {labels, values} = chartData(canvas);
    if (!labels.length) return drawNoData(ctx, width, height);
    const max = Math.max(...values, 1);
    const rowHeight = Math.min(42, (height - 30) / labels.length);
    labels.forEach((label, index) => {
        const y = 22 + index * rowHeight;
        const labelWidth = Math.min(170, width * .36);
        const barWidth = ((width - labelWidth - 58) * values[index]) / max;
        ctx.fillStyle = '#14213D';
        ctx.font = '12px Poppins, Arial';
        ctx.textAlign = 'left';
        ctx.fillText(label.slice(0, 24), 14, y + 14);
        ctx.fillStyle = '#E8EEF8';
        ctx.fillRect(labelWidth, y, width - labelWidth - 44, 18);
        ctx.fillStyle = palette[index % palette.length];
        ctx.fillRect(labelWidth, y, Math.max(barWidth, 2), 18);
        ctx.fillStyle = '#7B8799';
        ctx.fillText(values[index], width - 30, y + 14);
    });
}

function drawDonut(canvas) {
    const {ctx, width, height} = setupCanvas(canvas);
    const {labels, values} = chartData(canvas);
    const total = values.reduce((sum, value) => sum + value, 0);
    if (!labels.length || total === 0) return drawNoData(ctx, width, height);
    const cx = width * .38;
    const cy = height * .48;
    const radius = Math.min(width, height) * .28;
    let start = -Math.PI / 2;
    values.forEach((value, index) => {
        const angle = (value / total) * Math.PI * 2;
        ctx.beginPath();
        ctx.moveTo(cx, cy);
        ctx.arc(cx, cy, radius, start, start + angle);
        ctx.closePath();
        ctx.fillStyle = palette[index % palette.length];
        ctx.fill();
        start += angle;
    });
    ctx.beginPath();
    ctx.arc(cx, cy, radius * .58, 0, Math.PI * 2);
    ctx.fillStyle = '#fff';
    ctx.fill();
    ctx.fillStyle = '#14213D';
    ctx.font = '700 22px Poppins, Arial';
    ctx.textAlign = 'center';
    ctx.fillText(total, cx, cy + 8);
    labels.forEach((label, index) => {
        const x = width * .68;
        const y = 34 + index * 24;
        ctx.fillStyle = palette[index % palette.length];
        ctx.fillRect(x, y - 10, 10, 10);
        ctx.fillStyle = '#14213D';
        ctx.font = '12px Poppins, Arial';
        ctx.textAlign = 'left';
        ctx.fillText(`${label}: ${values[index]}`, x + 16, y);
    });
}

function drawLine(canvas) {
    const {ctx, width, height} = setupCanvas(canvas);
    const {labels, values} = chartData(canvas);
    if (!labels.length) return drawNoData(ctx, width, height);
    const max = Math.max(...values, 1);
    const left = 38;
    const top = 24;
    const bottom = height - 42;
    const plotWidth = width - left - 28;
    const plotHeight = bottom - top;
    ctx.strokeStyle = '#E8EEF8';
    for (let i = 0; i < 4; i++) {
        const y = top + (plotHeight / 3) * i;
        ctx.beginPath(); ctx.moveTo(left, y); ctx.lineTo(width - 16, y); ctx.stroke();
    }
    const points = values.map((value, index) => {
        const denominator = Math.max(labels.length - 1, 1);
        return {
            x: left + (plotWidth / denominator) * index,
            y: bottom - (value / max) * plotHeight
        };
    });
    ctx.strokeStyle = '#1746A2';
    ctx.lineWidth = 3;
    ctx.beginPath();
    points.forEach((point, index) => index ? ctx.lineTo(point.x, point.y) : ctx.moveTo(point.x, point.y));
    ctx.stroke();
    points.forEach((point, index) => {
        ctx.fillStyle = '#18A957';
        ctx.beginPath(); ctx.arc(point.x, point.y, 5, 0, Math.PI * 2); ctx.fill();
        ctx.fillStyle = '#14213D';
        ctx.font = '12px Poppins, Arial';
        ctx.textAlign = 'center';
        ctx.fillText(values[index], point.x, point.y - 10);
        ctx.fillStyle = '#7B8799';
        ctx.fillText(labels[index].slice(0, 12), point.x, height - 14);
    });
}

document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
    const type = canvas.dataset.chartType || 'bar';
    if (type === 'donut') drawDonut(canvas);
    if (type === 'bar') drawBar(canvas);
    if (type === 'horizontal') drawHorizontal(canvas);
    if (type === 'line') drawLine(canvas);
});
</script>
@endsection
