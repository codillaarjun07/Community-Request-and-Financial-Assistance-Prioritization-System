@extends('layouts.admin')
@section('title', 'Master List')
@section('content')
<x-page-header title="Master List" subtitle="Approved applicants and advisory priority scores" />
<x-search-filter>
    <x-slot:search>
        <div class="field"><label>Search</label><input name="search" value="{{ request('search') }}" placeholder="Name or barangay"></div>
    </x-slot:search>
    <div class="field"><label>Barangay</label><select name="barangay"><option value="">All</option>@foreach($barangays as $barangay)<option @selected(request('barangay')===$barangay)>{{ $barangay }}</option>@endforeach</select></div>
    <div class="field"><label>Classification</label><select name="classification_id"><option value="">All</option>@foreach($classifications as $classification)<option value="{{ $classification->id }}" @selected(request('classification_id')==$classification->id)>{{ $classification->name }}</option>@endforeach</select></div>
    <div class="field"><label>Minimum Score</label><input name="min_score" type="number" value="{{ request('min_score') }}"></div>
</x-search-filter>
<x-data-table>
    <table class="table">
        <thead><tr><th>Name</th><th>Barangay</th><th>Classification</th><th>Income</th><th>AI-Assisted Priority Score</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($records as $record)
            <tr>
                <td>{{ $record->full_name }}</td>
                <td>{{ $record->barangay }}</td>
                <td>{{ $record->classification?->name ?? 'N/A' }}</td>
                <td>PHP {{ number_format($record->monthly_income, 2) }}</td>
                <td>{{ $record->ai_priority_score }}</td>
                <td><x-status-badge :status="$record->approval_status" /></td>
                <td class="actions"><a class="btn btn-outline" href="{{ route('master-list.show', $record) }}">View</a><a class="btn btn-outline" href="{{ route('master-list.edit', $record) }}">Edit</a></td>
            </tr>
        @empty
            <tr><td colspan="7">No records found.</td></tr>
        @endforelse
        </tbody>
    </table>
    <x-pagination :items="$records" />
</x-data-table>
@endsection
