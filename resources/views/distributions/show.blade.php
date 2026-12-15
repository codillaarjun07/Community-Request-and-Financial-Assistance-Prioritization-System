@extends('layouts.admin')
@section('title', 'Distribution Details')
@section('content')
<x-page-header title="{{ $distribution->beneficiary->masterList->full_name }}" subtitle="Distribution details" />
<div class="card">
    <p><strong>Allotment:</strong> {{ $distribution->allotment->project_name }}</p>
    <p><strong>Release Status:</strong> <x-status-badge :status="$distribution->release_status" /></p>
    <p><strong>Released Amount:</strong> PHP {{ number_format($distribution->released_amount, 2) }}</p>
    <p><strong>Released At:</strong> {{ $distribution->released_at?->format('M d, Y h:i A') ?? 'N/A' }}</p>
    <p><strong>Released By:</strong> {{ $distribution->releasedBy?->full_name ?? 'N/A' }}</p>
    <p><strong>Remarks:</strong> {{ $distribution->remarks ?? 'N/A' }}</p>
    <a class="btn btn-primary" href="{{ route('distributions.edit', $distribution) }}">Update Release</a>
</div>
@endsection
