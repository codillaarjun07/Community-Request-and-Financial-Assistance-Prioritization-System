@extends('layouts.admin')
@section('title', 'Master List Profile')
@section('content')
<x-page-header title="{{ $record->full_name }}" subtitle="Master List profile" />
<div class="grid grid-2">
    <div class="card">
        <p><strong>Barangay:</strong> {{ $record->barangay }}</p>
        <p><strong>Classification:</strong> {{ $record->classification?->name ?? 'N/A' }}</p>
        <p><strong>Monthly Income:</strong> PHP {{ number_format($record->monthly_income, 2) }}</p>
        <p><strong>Household Size:</strong> {{ $record->household_size }}</p>
        <p><strong>Employment:</strong> {{ $record->employment_status ?? 'N/A' }}</p>
        <p><strong>Status:</strong> <x-status-badge :status="$record->approval_status" /></p>
    </div>
    <div class="card">
        <h3>AI Recommendation</h3>
        <p><strong>Socio-economic Score:</strong> {{ $record->socio_economic_score }}</p>
        <p><strong>AI-Assisted Priority Score:</strong> {{ $record->ai_priority_score }}</p>
        <div class="note">This recommendation is advisory. Final approval remains with authorized LGU personnel.</div>
    </div>
</div>
<div class="card">
    <h3>Assistance History</h3>
    <table class="table"><thead><tr><th>Allotment</th><th>Share</th><th>Status</th></tr></thead><tbody>
        @forelse($record->beneficiaries as $beneficiary)
            <tr><td>{{ $beneficiary->allotment?->project_name }}</td><td>PHP {{ number_format($beneficiary->share_amount, 2) }}</td><td><x-status-badge :status="$beneficiary->status" /></td></tr>
        @empty
            <tr><td colspan="3">No assistance history yet.</td></tr>
        @endforelse
    </tbody></table>
</div>
@endsection
