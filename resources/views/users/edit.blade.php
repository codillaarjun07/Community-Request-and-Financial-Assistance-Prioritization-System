@extends('layouts.admin')
@section('title', 'Edit User')
@section('content')
<x-page-header title="Edit User" subtitle="{{ $user->full_name }}" />
<form class="card" method="POST" action="{{ route('users.update', $user) }}">
    @csrf @method('PUT')
    @include('users.form', ['user' => $user, 'requirePassword' => false])
    <button class="btn btn-primary">Save Changes</button>
</form>
@endsection
