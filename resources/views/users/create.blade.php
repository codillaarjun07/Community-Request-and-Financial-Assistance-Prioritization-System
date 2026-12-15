@extends('layouts.admin')
@section('title', 'Create User')
@section('content')
<x-page-header title="Create User" subtitle="Manual admin override account creation" />
<form class="card" method="POST" action="{{ route('users.store') }}">
    @csrf
    @include('users.form', ['user' => null, 'requirePassword' => true])
    <button class="btn btn-primary">Create User</button>
</form>
@endsection
