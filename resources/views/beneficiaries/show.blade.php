@extends('layouts.admin')
@section('title', 'Beneficiary Details')
@section('content')
<x-page-header title="{{ $beneficiary->masterList->full_name }}" subtitle="Beneficiary record" />
<div class="grid grid-2">
    <div class="card"><p><strong>Allotment:</strong> {{ $beneficiary->allotment->project_name }}</p><p><strong>Barangay:</strong> {{ $beneficiary->masterList->barangay }}</p><p><strong>Classification:</strong> {{ $beneficiary->masterList->classification?->name ?? 'N/A' }}</p><p><strong>Share Amount:</strong> PHP {{ number_format($beneficiary->share_amount, 2) }}</p><p><strong>Status:</strong> <x-status-badge :status="$beneficiary->status" /></p></div>
    <div class="card"><p><strong>Priority Score:</strong> {{ $beneficiary->priority_score }}</p><p><strong>Release Status:</strong> <x-status-badge :status="$beneficiary->distribution?->release_status" /></p><p><strong>Released Amount:</strong> PHP {{ number_format($beneficiary->distribution?->released_amount ?? 0, 2) }}</p><p><strong>Released At:</strong> {{ $beneficiary->distribution?->released_at?->format('M d, Y h:i A') ?? 'N/A' }}</p></div>
</div>
@endsection
