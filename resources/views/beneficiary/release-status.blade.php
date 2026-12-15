@extends('layouts.beneficiary')
@section('title', 'My Release Status')
@section('content')
@php
    $totalReleased = $beneficiaries->sum(fn ($beneficiary) => $beneficiary->distribution?->released_amount ?? 0);
    $releasedRecords = $beneficiaries->filter(fn ($beneficiary) => $beneficiary->distribution?->release_status)->count();
@endphp

<section class="hero-card">
    <div class="hero-copy">
        <p class="eyebrow">Distribution monitoring</p>
        <h1>Release Status</h1>
        <p>Track scheduled, processing, and completed releases for every approved assistance record.</p>
    </div>
    <div class="hero-visual">
        <span>Total released</span>
        <strong>PHP {{ number_format($totalReleased, 2) }}</strong>
        <small>{{ $releasedRecords }} release record{{ $releasedRecords === 1 ? '' : 's' }} with distribution updates.</small>
    </div>
</section>

<section class="card section-card">
    <div class="panel-head">
        <div>
            <p class="eyebrow">Claims and releases</p>
            <h2>Distribution Records</h2>
        </div>
    </div>

    <div class="panel-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Allotment</th>
                        <th>Release Status</th>
                        <th>Released Amount</th>
                        <th>Released At</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($beneficiaries as $beneficiary)
                    <tr>
                        <td>
                            <span class="table-title">{{ $beneficiary->allotment?->project_name ?? 'Assistance project' }}</span>
                            <span class="muted small">{{ $beneficiary->allotment?->program_name ?? 'LGU assistance program' }}</span>
                        </td>
                        <td><x-status-badge :status="$beneficiary->distribution?->release_status" /></td>
                        <td><strong>PHP {{ number_format($beneficiary->distribution?->released_amount ?? 0, 2) }}</strong></td>
                        <td>{{ $beneficiary->distribution?->released_at?->format('M d, Y h:i A') ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="empty-state">No release records yet.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
