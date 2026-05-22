@extends('layouts.beneficiary')
@section('title', 'My Application Status')
@section('content')
@php
    $status = $application?->status ?? 'Not submitted';
@endphp

<section class="status-summary">
    <div class="status-icon">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3h7l4 4v14H7V3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M14 3v5h5M10 13h6M10 17h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    </div>
    <div>
        <p class="eyebrow" style="color:rgba(255,255,255,.78)">Application review</p>
        <h1>{{ $status }}</h1>
        <p>Review the progress of your request and any remarks from the LGU review team.</p>
    </div>
</section>

<div class="grid grid-2">
    <section class="card">
        <div class="panel-head" style="padding:0 0 16px;border-bottom:0">
            <div>
                <p class="eyebrow">Current status</p>
                <h2>Application Details</h2>
            </div>
            <x-status-badge :status="$application?->status" />
        </div>

        <div class="data-list">
            <div class="info-row">
                <span>Status</span>
                <strong>{{ $status }}</strong>
            </div>
            <div class="info-row">
                <span>Submitted</span>
                <strong>{{ $application?->created_at?->format('M d, Y') ?? 'N/A' }}</strong>
            </div>
            <div class="info-row">
                <span>Reviewed</span>
                <strong>{{ $application?->reviewed_at?->format('M d, Y') ?? 'N/A' }}</strong>
            </div>
            <div class="info-row">
                <span>Remarks</span>
                <strong>{{ $application?->remarks ?? 'No remarks yet' }}</strong>
            </div>
        </div>
    </section>

    <section class="card">
        <p class="eyebrow">Progress guide</p>
        <h2 style="margin-bottom:18px">Request Timeline</h2>
        <div class="timeline">
            <article class="timeline-item {{ $application ? 'done' : '' }}">
                <span class="timeline-dot">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <div>
                    <h3>Submitted</h3>
                    <p>Your request was received by the portal.</p>
                </div>
            </article>

            <article class="timeline-item {{ $application?->reviewed_at ? 'done' : '' }}">
                <span class="timeline-dot">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 8v4l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </span>
                <div>
                    <h3>Under Review</h3>
                    <p>LGU staff validate your information and supporting details.</p>
                </div>
            </article>

            <article class="timeline-item {{ in_array(strtolower($application?->status ?? ''), ['approved','endorsed','released']) ? 'done' : '' }}">
                <span class="timeline-dot">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 12 11 14 15 9M12 22c5-2 8-5.5 8-11V5l-8-3-8 3v6c0 5.5 3 9 8 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <div>
                    <h3>Decision</h3>
                    <p>Approved requests may proceed to beneficiary listing and release scheduling.</p>
                </div>
            </article>
        </div>
    </section>
</div>
@endsection
