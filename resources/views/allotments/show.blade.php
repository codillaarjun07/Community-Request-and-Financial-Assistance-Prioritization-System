@extends('layouts.admin')
@section('title', 'Allotment Details')
@section('content')
<x-page-header title="{{ $allotment->project_name }}" subtitle="Allotment beneficiary selection">
    <x-slot:action><a class="btn btn-outline" href="{{ route('allotments.edit', $allotment) }}">Edit</a></x-slot:action>
</x-page-header>
<div class="grid grid-3">
    <x-stat-card label="Budget" value="PHP {{ number_format($allotment->budget, 2) }}" />
    <x-stat-card label="Target Beneficiaries" :value="$allotment->number_of_beneficiaries" />
    <x-stat-card label="Selected" :value="$allotment->beneficiaries->count()" />
</div>
<div class="card"><p><strong>Department:</strong> {{ $allotment->department?->name ?? 'N/A' }} | <strong>Source:</strong> {{ $allotment->sourceOfFund?->name ?? 'N/A' }} | <strong>Status:</strong> <x-status-badge :status="$allotment->status" /></p><p>{{ $allotment->description }}</p></div>
<div class="card">
    <h3>Selected Beneficiaries</h3>
    <table class="table"><thead><tr><th>Name</th><th>Classification</th><th>Score</th><th>Share</th><th>Status</th><th>Release</th></tr></thead><tbody>
    @forelse($allotment->beneficiaries as $beneficiary)
        <tr><td>{{ $beneficiary->masterList->full_name }}</td><td>{{ $beneficiary->masterList->classification?->name ?? 'N/A' }}</td><td>{{ $beneficiary->priority_score }}</td><td>PHP {{ number_format($beneficiary->share_amount, 2) }}</td><td><x-status-badge :status="$beneficiary->status" /></td><td><x-status-badge :status="$beneficiary->distribution?->release_status" /></td></tr>
    @empty
        <tr><td colspan="6">No beneficiaries selected yet.</td></tr>
    @endforelse
    </tbody></table>
</div>
<form class="card" method="POST" action="{{ route('allotments.beneficiaries.add', $allotment) }}">
    @csrf
    <h3>AI-Assisted Beneficiary Candidates</h3>
    <div class="note">This recommendation is advisory. Final approval remains with authorized LGU personnel.</div>
    <table class="table"><thead><tr><th></th><th>Name</th><th>Barangay</th><th>Classification</th><th>AI-Assisted Priority Score</th></tr></thead><tbody>
        @forelse($candidates as $candidate)
            <tr><td><input type="checkbox" name="master_list_ids[]" value="{{ $candidate->id }}"></td><td>{{ $candidate->full_name }}</td><td>{{ $candidate->barangay }}</td><td>{{ $candidate->classification?->name ?? 'N/A' }}</td><td>{{ $candidate->candidate_score }}</td></tr>
        @empty
            <tr><td colspan="5">No available candidates.</td></tr>
        @endforelse
    </tbody></table>
    <button class="btn btn-accent" style="margin-top:12px">Add Selected Beneficiaries</button>
</form>
@endsection
