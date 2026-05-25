@extends('layouts.admin')
@section('title', 'Distribution')
@section('content')
<x-page-header title="Distribution" subtitle="Release and reporting are managed per allotment.">
    <x-slot:action>
        <a class="btn btn-outline" href="{{ route('distributions.report', request()->query()) }}">Generate Report</a>
    </x-slot:action>
</x-page-header>

<x-search-filter title="Distribution Filters">
    <x-slot:search>
        <div class="field"><label>Search Allotment</label><input name="search" value="{{ request('search') }}" placeholder="Project, department, or fund"></div>
    </x-slot:search>
    <div class="field"><label>Allotment Status</label><select name="status"><option value="">All</option>@foreach(['Active','Completed','Cancelled'] as $status)<option @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select></div>
    <div class="field"><label>Release Status</label><select name="release_status"><option value="">All</option>@foreach(['Pending','For Verification','Released','Cancelled'] as $status)<option @selected(request('release_status')===$status)>{{ $status }}</option>@endforeach</select></div>
</x-search-filter>

<div class="distribution-summary-grid">
    <div class="distribution-summary-card">
        <span>Allotments</span>
        <strong>{{ $allotments->total() }}</strong>
    </div>
    <div class="distribution-summary-card">
        <span>Visible Beneficiaries</span>
        <strong>{{ $allotments->sum('beneficiaries_count') }}</strong>
    </div>
    <div class="distribution-summary-card">
        <span>Pending Releases</span>
        <strong>{{ $allotments->sum('pending_releases_count') + $allotments->sum('verification_releases_count') }}</strong>
    </div>
    <div class="distribution-summary-card">
        <span>Released</span>
        <strong>{{ $allotments->sum('released_releases_count') }}</strong>
    </div>
</div>

<x-data-table>
    <table class="table">
        <thead>
            <tr>
                <th>Allotment</th>
                <th>Department</th>
                <th>Beneficiaries</th>
                <th>Pending</th>
                <th>Released</th>
                <th>Total Released</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($allotments as $allotment)
            <tr>
                <td>
                    <strong>{{ $allotment->project_name }}</strong><br>
                    <span class="muted">{{ $allotment->sourceOfFund?->name ?? 'No fund source' }}</span>
                </td>
                <td>{{ $allotment->department?->name ?? 'N/A' }}</td>
                <td>{{ $allotment->beneficiaries_count }}</td>
                <td>{{ $allotment->pending_releases_count + $allotment->verification_releases_count }}</td>
                <td>{{ $allotment->released_releases_count }}</td>
                <td>PHP {{ number_format((float) ($allotment->released_total ?? 0), 2) }}</td>
                <td><x-status-badge :status="$allotment->status" /></td>
                <td class="actions">
                    <a class="btn btn-primary" href="{{ route('distributions.release.view', $allotment) }}">Release</a>
                    <a class="btn btn-outline" href="{{ route('distributions.report', ['allotment_id' => $allotment->id]) }}">Report</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="8">No allotments found.</td></tr>
        @endforelse
        </tbody>
    </table>
    <x-pagination :items="$allotments" />
</x-data-table>

<style>
    .distribution-summary-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:18px}
    .distribution-summary-card{background:#fff;border:1px solid var(--border);border-radius:8px;padding:18px;box-shadow:0 12px 28px rgba(15,31,92,.06)}
    .distribution-summary-card span{display:block;color:var(--muted);font-size:12px;font-weight:800;text-transform:uppercase}
    .distribution-summary-card strong{display:block;color:var(--primary-deep);font-size:26px;margin-top:6px}
    @media(max-width:900px){.distribution-summary-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:640px){.distribution-summary-grid{grid-template-columns:1fr}}
</style>
@endsection
