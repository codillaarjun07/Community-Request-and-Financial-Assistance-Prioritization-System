@extends('layouts.admin')
@section('title', 'Users')
@section('content')
<x-page-header title="Users" subtitle="Admin-only account management">
    <x-slot:action><a class="btn btn-primary" href="{{ route('users.create') }}">Create User</a></x-slot:action>
</x-page-header>
<x-search-filter>
    <x-slot:search>
        <div class="field"><label>Search</label><input name="search" value="{{ request('search') }}" placeholder="Name, email, or username"></div>
    </x-slot:search>
    <div class="field"><label>Role</label><select name="role_id"><option value="">All</option>@foreach($roles as $role)<option value="{{ $role->id }}" @selected(request('role_id')==$role->id)>{{ $role->name }}</option>@endforeach</select></div>
    <div class="field"><label>Status</label><select name="status"><option value="">All</option>@foreach(['Active','Inactive'] as $status)<option @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select></div>
</x-search-filter>
<x-data-table>
    <table class="table"><thead><tr><th>Name</th><th>Email</th><th>Username</th><th>Role</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse($users as $user)
        <tr><td>{{ $user->full_name }}</td><td>{{ $user->email }}</td><td>{{ $user->username }}</td><td>{{ $user->role?->name }}</td><td><x-status-badge :status="$user->status" /></td><td class="actions"><a class="btn btn-outline" href="{{ route('users.edit', $user) }}">Edit</a><form method="POST" action="{{ route('users.destroy', $user) }}">@csrf @method('DELETE')<button class="btn btn-danger">Deactivate</button></form></td></tr>
    @empty
        <tr><td colspan="6">No users found.</td></tr>
    @endforelse
    </tbody></table>
    <x-pagination :items="$users" />
</x-data-table>
@endsection
