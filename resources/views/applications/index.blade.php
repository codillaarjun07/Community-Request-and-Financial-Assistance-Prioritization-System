@extends('layouts.admin')
@section('title', 'Applications')
@section('content')
<x-page-header title="Beneficiary Applications" subtitle="Review public submissions" />
<x-search-filter>
    <div class="field"><label>Search</label><input name="search" value="{{ request('search') }}" placeholder="Name or barangay"></div>
    <div class="field"><label>Status</label><select name="status"><option value="">All</option>@foreach(['Pending','Approved','Rejected'] as $status)<option @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select></div>
    <div class="field"><label>Barangay</label><select name="barangay"><option value="">All</option>@foreach($barangays as $barangay)<option @selected(request('barangay')===$barangay)>{{ $barangay }}</option>@endforeach</select></div>
    <div class="field"><label>Classification</label><select name="classification_id"><option value="">All</option>@foreach($classifications as $classification)<option value="{{ $classification->id }}" @selected(request('classification_id')==$classification->id)>{{ $classification->name }}</option>@endforeach</select></div>
    <button class="btn btn-primary">Filter</button>
</x-search-filter>
<x-data-table>
    <table class="table">
        <thead><tr><th>Name</th><th>Barangay</th><th>Classification</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
        <tbody>
        @forelse($applications as $application)
            <tr>
                <td>{{ $application->full_name }}</td>
                <td>{{ $application->barangay }}</td>
                <td>{{ $application->classification?->name ?? 'N/A' }}</td>
                <td><x-status-badge :status="$application->status" /></td>
                <td>{{ $application->created_at->format('M d, Y') }}</td>
                <td><a class="btn btn-outline" href="{{ route('applications.show', $application) }}">View</a></td>
            </tr>
        @empty
            <tr><td colspan="6">No applications found.</td></tr>
        @endforelse
        </tbody>
    </table>
    <x-pagination :items="$applications" />
</x-data-table>
@endsection
