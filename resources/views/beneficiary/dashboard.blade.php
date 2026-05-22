@extends('layouts.beneficiary')
@section('title', 'My Dashboard')
@section('content')
@php
    $applicationStatus = $application?->status ?? 'No application';
    $masterListStatus = $masterList?->approval_status ?? 'N/A';
    $eligibleCount = $beneficiaries->where('status', '!=', 'Removed')->count();
    $eligibilityStatus = $eligibleCount ? 'Eligible' : 'For Review';
    $latestRelease = $beneficiaries->first()?->distribution?->release_status ?? 'N/A';
@endphp

<section class="hero-card">
    <div class="hero-copy">
        <p class="eyebrow">LGU assistance portal</p>
        <h1>Good day, {{ auth()->user()?->full_name ?? auth()->user()?->name ?? 'Beneficiary' }}!</h1>
        <p>Track your submitted request, monitor assistance releases, and keep your beneficiary profile updated from one secure workspace.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="{{ route('beneficiary.application.status') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3h7l4 4v14H7V3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M14 3v5h5M10 13h6M10 17h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                View Application
            </a>
            <a class="btn btn-secondary" href="{{ route('beneficiary.notifications') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M10 21h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Read Updates
            </a>
        </div>
    </div>

    <div class="hero-visual">
        <span>Current eligibility</span>
        <strong>{{ $eligibilityStatus }}</strong>
        <small>{{ $eligibleCount }} active assistance record{{ $eligibleCount === 1 ? '' : 's' }} linked to your account.</small>
    </div>
</section>

<div class="grid grid-4">
    <div class="card stat stat-blue">
        <div>
            <span class="stat-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3h7l4 4v14H7V3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M14 3v5h5" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg></span>
            <span>Application Status</span>
            <strong>{{ $applicationStatus }}</strong>
        </div>
        <small>Your latest submitted request status.</small>
    </div>

    <div class="card stat stat-green">
        <div>
            <span class="stat-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 12 11 14 15 9M12 22c5-2 8-5.5 8-11V5l-8-3-8 3v6c0 5.5 3 9 8 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <span>Master List Status</span>
            <strong>{{ $masterListStatus }}</strong>
        </div>
        <small>Indicates your current list verification.</small>
    </div>

    <div class="card stat stat-purple">
        <div>
            <span class="stat-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16 11a4 4 0 1 0-8 0M4 21a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span>
            <span>Current Eligibility</span>
            <strong>{{ $eligibilityStatus }}</strong>
        </div>
        <small>Based on your active beneficiary records.</small>
    </div>

    <div class="card stat stat-orange">
        <div>
            <span class="stat-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16v10H4V7Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M8 12h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span>
            <span>Latest Release</span>
            <strong>{{ $latestRelease }}</strong>
        </div>
        <small>Most recent release status from distributions.</small>
    </div>
</div>

<div class="grid grid-2">
    <section class="card section-card">
        <div class="panel-head">
            <div>
                <p class="eyebrow">Assistance</p>
                <h2>Recent Assistance</h2>
            </div>
            <a class="panel-link" href="{{ route('beneficiary.assistance.history') }}">View all</a>
        </div>

        <div class="panel-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Allotment</th>
                            <th>Status</th>
                            <th>Release</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($beneficiaries as $beneficiary)
                        <tr>
                            <td>
                                <span class="table-title">{{ $beneficiary->allotment?->project_name ?? 'Assistance project' }}</span>
                                <span class="muted small">{{ $beneficiary->allotment?->program_name ?? 'LGU assistance program' }}</span>
                            </td>
                            <td><x-status-badge :status="$beneficiary->status" /></td>
                            <td><x-status-badge :status="$beneficiary->distribution?->release_status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="3"><div class="empty-state">No assistance history yet.</div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="card section-card">
        <div class="panel-head">
            <div>
                <p class="eyebrow">Updates</p>
                <h2>Notifications</h2>
            </div>
            <a class="panel-link" href="{{ route('beneficiary.notifications') }}">Open inbox</a>
        </div>

        <div class="panel-body">
            <div class="list-stack">
            @forelse($notifications->take(4) as $notification)
                <article class="notification-item">
                    <span class="notification-mark">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                    </span>
                    <div>
                        <h3>{{ $notification->title }}</h3>
                        <p>{{ $notification->message }}</p>
                        <time>{{ $notification->created_at?->diffForHumans() ?? 'Recently' }}</time>
                    </div>
                </article>
            @empty
                <div class="empty-state">No notifications yet.</div>
            @endforelse
            </div>
        </div>
    </section>
</div>
@endsection
