@extends('layouts.admin')
@section('title', 'Beneficiaries')
@section('content')
<x-page-header title="Beneficiaries" subtitle="Selected beneficiaries under allotments" />
<x-search-filter>
    <x-slot:search>
        <div class="field"><label>Search</label><input name="search" value="{{ request('search') }}" placeholder="Beneficiary name"></div>
    </x-slot:search>
    <div class="field"><label>Allotment</label><select name="allotment_id"><option value="">All</option>@foreach($allotments as $allotment)<option value="{{ $allotment->id }}" @selected(request('allotment_id')==$allotment->id)>{{ $allotment->project_name }}</option>@endforeach</select></div>
    <div class="field"><label>Status</label><select name="status"><option value="">All</option>@foreach(['Recommended','Endorsed','Approved','Removed'] as $status)<option @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select></div>
</x-search-filter>
<x-data-table>
    <table class="table"><thead><tr><th>Name</th><th>Allotment</th><th>Barangay</th><th>Share</th><th>Priority</th><th>Status</th><th>Release</th><th></th></tr></thead><tbody>
    @forelse($beneficiaries as $beneficiary)
        <tr><td>{{ $beneficiary->masterList->full_name }}</td><td>{{ $beneficiary->allotment->project_name }}</td><td>{{ $beneficiary->masterList->barangay }}</td><td>PHP {{ number_format($beneficiary->share_amount, 2) }}</td><td>{{ $beneficiary->priority_score }}</td><td><x-status-badge :status="$beneficiary->status" /></td><td><x-status-badge :status="$beneficiary->distribution?->release_status" /></td><td class="actions"><a class="btn btn-outline" href="{{ route('beneficiaries.show', $beneficiary) }}">View</a><a class="btn btn-outline" href="{{ route('beneficiaries.edit', $beneficiary) }}">Edit</a></td></tr>
    @empty
        <tr><td colspan="8">No beneficiaries found.</td></tr>
    @endforelse
    </tbody></table>
    <x-pagination :items="$beneficiaries" />
</x-data-table>
@endsection
