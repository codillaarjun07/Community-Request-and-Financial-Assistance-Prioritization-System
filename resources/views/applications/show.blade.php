@extends('layouts.admin')
@section('title', 'Application Details')
@section('content')
<x-page-header title="Application Details" subtitle="Review applicant information and advisory priority score" />
<div class="grid grid-2">
    <div class="card">
        <h3>Applicant Information</h3>
        <p><strong>Name:</strong> {{ $application->full_name }}</p>
        <p><strong>Gender:</strong> {{ $application->gender }}</p>
        <p><strong>Birthdate:</strong> {{ $application->birthdate->format('M d, Y') }}</p>
        <p><strong>Contact:</strong> {{ $application->contact_number }}</p>
        <p><strong>Email:</strong> {{ $application->email ?? 'N/A' }}</p>
        <p><strong>Address:</strong> {{ $application->address }}, {{ $application->barangay }}</p>
        <p><strong>Status:</strong> <x-status-badge :status="$application->status" /></p>
        @if($application->supporting_document)
            <p><a class="btn btn-outline" href="{{ route('applications.document', $application) }}">Download Supporting Document</a></p>
        @endif
    </div>
    <div class="card">
        <h3>Socio-economic Information</h3>
        <p><strong>Classification:</strong> {{ $application->classification?->name ?? 'N/A' }}</p>
        <p><strong>Monthly Income:</strong> PHP {{ number_format($application->monthly_income, 2) }}</p>
        <p><strong>Household Size:</strong> {{ $application->household_size }}</p>
        <p><strong>Employment:</strong> {{ $application->employment_status ?? 'N/A' }}</p>
        <p><strong>Civil Status:</strong> {{ $application->civil_status ?? 'N/A' }}</p>
        <div class="note"><strong>AI-Assisted Priority Score:</strong> {{ $score }}/100<br>This recommendation is advisory. Final approval remains with authorized LGU personnel.</div>
    </div>
</div>
<div class="card">
    <h3>Reason for Assistance</h3>
    <p>{{ $application->reason_for_assistance }}</p>
    @if($application->remarks)<p><strong>Review Remarks:</strong> {{ $application->remarks }}</p>@endif
</div>
@if($application->status === 'Pending')
<div class="grid grid-2">
    <form class="card" method="POST" action="{{ route('applications.approve', $application) }}">
        @csrf
        <h3>Approve Application</h3>
        <x-form-textarea label="Remarks" name="remarks" />
        <button class="btn btn-accent">Approve and Create Beneficiary Account</button>
    </form>
    <form class="card" method="POST" action="{{ route('applications.reject', $application) }}">
        @csrf
        <h3>Reject Application</h3>
        <x-form-textarea label="Remarks" name="remarks" required />
        <button class="btn btn-danger">Reject Application</button>
    </form>
</div>
@endif
@endsection
