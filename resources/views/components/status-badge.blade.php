@props(['status'])
@php $class = 'badge-' . str_replace(' ', '-', strtolower((string) $status)); @endphp
<span class="badge {{ $class }}">{{ $status ?: 'N/A' }}</span>
