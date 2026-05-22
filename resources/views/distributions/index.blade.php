@extends('layouts.admin')
@section('title', 'Distribution')
@section('content')
<x-page-header title="Distribution" subtitle="Assistance release tracking">
    <x-slot:action><a class="btn btn-outline" href="{{ route('distributions.report') }}">Printable Report</a></x-slot:action>
</x-page-header>
<x-search-filter>
    <div class="field"><label>Allotment</label><select name="allotment_id"><option value="">All</option>@foreach($allotments as $allotment)<option value="{{ $allotment->id }}" @selected(request('allotment_id')==$allotment->id)>{{ $allotment->project_name }}</option>@endforeach</select></div>
    <div class="field"><label>Release Status</label><select name="release_status"><option value="">All</option>@foreach(['Pending','For Verification','Released','Cancelled'] as $status)<option @selected(request('release_status')===$status)>{{ $status }}</option>@endforeach</select></div>
    <div class="field"><label>Barangay</label><input name="barangay" value="{{ request('barangay') }}"></div>
    <button class="btn btn-primary">Filter</button>
</x-search-filter>
<x-data-table>
    <table class="table"><thead><tr><th>Beneficiary</th><th>Allotment</th><th>Barangay</th><th>Status</th><th>Released Amount</th><th></th></tr></thead><tbody>
    @forelse($distributions as $distribution)
        <tr><td>{{ $distribution->beneficiary->masterList->full_name }}</td><td>{{ $distribution->allotment->project_name }}</td><td>{{ $distribution->beneficiary->masterList->barangay }}</td><td><x-status-badge :status="$distribution->release_status" /></td><td>PHP {{ number_format($distribution->released_amount, 2) }}</td><td class="actions"><a class="btn btn-outline" href="{{ route('distributions.show', $distribution) }}">View</a><a class="btn btn-outline" href="{{ route('distributions.edit', $distribution) }}">Update</a></td></tr>
    @empty
        <tr><td colspan="6">No distribution records found.</td></tr>
    @endforelse
    </tbody></table>
    <x-pagination :items="$distributions" />
</x-data-table>
@endsection
