@extends('layouts.admin')
@section('title', 'Allotments')
@section('content')
<x-page-header title="Allotments" subtitle="Projects and assistance budgets">
    <x-slot:action><a class="btn btn-primary" href="{{ route('allotments.create') }}">Create Allotment</a></x-slot:action>
</x-page-header>
<x-search-filter>
    <x-slot:search>
        <div class="field"><label>Search</label><input name="search" value="{{ request('search') }}" placeholder="Project name"></div>
    </x-slot:search>
    <div class="field"><label>Status</label><select name="status"><option value="">All</option>@foreach(['Active','Completed','Cancelled'] as $status)<option @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select></div>
</x-search-filter>
<x-data-table>
    <table class="table"><thead><tr><th>Project</th><th>Department</th><th>Fund</th><th>Budget</th><th>Slots</th><th>Selected</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse($allotments as $allotment)
            <tr>
                <td>{{ $allotment->project_name }}</td><td>{{ $allotment->department?->name ?? 'N/A' }}</td><td>{{ $allotment->sourceOfFund?->name ?? 'N/A' }}</td>
                <td>PHP {{ number_format($allotment->budget, 2) }}</td><td>{{ $allotment->number_of_beneficiaries }}</td><td>{{ $allotment->beneficiaries_count }}</td>
                <td><x-status-badge :status="$allotment->status" /></td><td class="actions"><a class="btn btn-outline" href="{{ route('allotments.show', $allotment) }}">View</a><a class="btn btn-outline" href="{{ route('allotments.edit', $allotment) }}">Edit</a></td>
            </tr>
        @empty
            <tr><td colspan="8">No allotments found.</td></tr>
        @endforelse
    </tbody></table>
    <x-pagination :items="$allotments" />
</x-data-table>
@endsection
