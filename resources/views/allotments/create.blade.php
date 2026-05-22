@extends('layouts.admin')
@section('title', 'Create Allotment')
@section('content')
<x-page-header title="Create Allotment" subtitle="Set project budget and target beneficiaries" />
<form class="card" method="POST" action="{{ route('allotments.store') }}">
    @csrf
    @include('allotments.form', ['allotment' => null])
    <button class="btn btn-primary">Create Allotment</button>
</form>
@endsection
