@extends('layouts.admin')
@section('title', 'Audit Logs')
@section('content')
<x-page-header title="Audit Logs" subtitle="System activity trail" />
<x-search-filter>
    <x-slot:search>
        <div class="field"><label>Search</label><input name="search" value="{{ request('search') }}" placeholder="Action or description"></div>
    </x-slot:search>
    <div class="field"><label>Actor</label><select name="user_id"><option value="">All</option>@foreach($users as $user)<option value="{{ $user->id }}" @selected(request('user_id')==$user->id)>{{ $user->full_name }}</option>@endforeach</select></div>
    <div class="field"><label>Date From</label><input name="date_from" type="date" value="{{ request('date_from') }}"></div>
    <div class="field"><label>Date To</label><input name="date_to" type="date" value="{{ request('date_to') }}"></div>
</x-search-filter>
<x-data-table>
    <table class="table"><thead><tr><th>Date</th><th>Actor</th><th>Action</th><th>Description</th><th>IP</th></tr></thead><tbody>
    @forelse($logs as $log)
        <tr><td>{{ $log->created_at->format('M d, Y h:i A') }}</td><td>{{ $log->user?->full_name ?? 'System/Public' }}</td><td>{{ $log->action }}</td><td>{{ $log->description }}</td><td>{{ $log->ip_address }}</td></tr>
    @empty
        <tr><td colspan="5">No audit logs found.</td></tr>
    @endforelse
    </tbody></table>
    <x-pagination :items="$logs" />
</x-data-table>
@endsection
