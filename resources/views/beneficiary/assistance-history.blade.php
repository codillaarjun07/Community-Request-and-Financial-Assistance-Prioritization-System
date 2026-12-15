@extends('layouts.beneficiary')
@section('title', 'My Assistance History')
@section('content')
@php
    $totalRecords = $beneficiaries->count();
    $totalAmount = $beneficiaries->sum('share_amount');
    $activeRecords = $beneficiaries->where('status', '!=', 'Removed')->count();
@endphp

<section class="hero-card">
    <div class="hero-copy">
        <p class="eyebrow">Assistance ledger</p>
        <h1>Assistance History</h1>
        <p>Review the projects, allotments, and share amounts associated with your beneficiary account.</p>
    </div>
    <div class="hero-visual">
        <span>Total assistance value</span>
        <strong>PHP {{ number_format($totalAmount, 2) }}</strong>
        <small>{{ $totalRecords }} assistance record{{ $totalRecords === 1 ? '' : 's' }} found.</small>
    </div>
</section>

<div class="grid grid-3">
    <div class="card stat stat-blue">
        <span>Total Records</span>
        <strong>{{ $totalRecords }}</strong>
        <small>Assistance records linked to your profile.</small>
    </div>
    <div class="card stat stat-green">
        <span>Active Records</span>
        <strong>{{ $activeRecords }}</strong>
        <small>Records that are still active for review or release.</small>
    </div>
    <div class="card stat stat-orange">
        <span>Total Share Amount</span>
        <strong>PHP {{ number_format($totalAmount, 2) }}</strong>
        <small>Combined value of recorded assistance shares.</small>
    </div>
</div>

<section class="card section-card">
    <div class="panel-head">
        <div>
            <p class="eyebrow">Records</p>
            <h2>All Assistance Entries</h2>
        </div>
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Allotment</th>
                        <th>Share Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($beneficiaries as $beneficiary)
                    <tr>
                        <td>
                            <span class="table-title">{{ $beneficiary->allotment?->project_name ?? 'Assistance project' }}</span>
                            <span class="muted small">{{ $beneficiary->allotment?->program_name ?? 'LGU assistance program' }}</span>
                        </td>
                        <td><strong>PHP {{ number_format($beneficiary->share_amount, 2) }}</strong></td>
                        <td><x-status-badge :status="$beneficiary->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="3"><div class="empty-state">No assistance history yet.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
