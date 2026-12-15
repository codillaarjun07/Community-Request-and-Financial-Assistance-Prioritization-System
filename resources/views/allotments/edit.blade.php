@extends('layouts.admin')
@section('title', 'Edit Allotment')
@section('content')
<x-page-header title="Edit Allotment" subtitle="{{ $allotment->project_name }}" />
<form class="card" method="POST" action="{{ route('allotments.update', $allotment) }}">
    @csrf @method('PUT')
    @include('allotments.form', ['allotment' => $allotment])
    <button class="btn btn-primary">Save Changes</button>
</form>
@endsection
