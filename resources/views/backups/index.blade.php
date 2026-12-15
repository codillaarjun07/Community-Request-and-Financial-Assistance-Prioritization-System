@extends('layouts.admin')
@section('title', 'Backup')
@section('content')
<x-page-header title="Backup" subtitle="Admin-only local backup history">
    <x-slot:action><form method="POST" action="{{ route('backups.generate') }}">@csrf<button class="btn btn-primary">Generate Backup</button></form></x-slot:action>
</x-page-header>
<x-data-table>
    <table class="table"><thead><tr><th>File</th><th>Database</th><th>Size</th><th>Created By</th><th>Date</th><th></th></tr></thead><tbody>
    @forelse($backups as $backup)
        <tr><td>{{ $backup->file_name }}</td><td>{{ $backup->database_name }}</td><td>{{ number_format(($backup->file_size ?? 0) / 1024, 1) }} KB</td><td>{{ $backup->creator?->full_name }}</td><td>{{ $backup->created_at->format('M d, Y h:i A') }}</td><td class="actions"><a class="btn btn-outline" href="{{ route('backups.download', $backup) }}">Download</a><form method="POST" action="{{ route('backups.destroy', $backup) }}">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form></td></tr>
    @empty
        <tr><td colspan="6">No backups generated yet.</td></tr>
    @endforelse
    </tbody></table>
    <x-pagination :items="$backups" />
</x-data-table>
@endsection
