@extends('layouts.admin')
@section('title', 'Settings')
@section('content')
<x-page-header title="Settings" subtitle="Reference data management" />
<form class="card" method="POST" action="{{ route('settings.store') }}">
    @csrf
    <div class="grid grid-3">
        <x-form-select label="Reference Type" name="type" :options="['department'=>'Department','source_of_fund'=>'Source of Fund','classification'=>'Classification','role'=>'Role']" required />
        <x-form-input label="Name" name="name" required />
        <x-form-input label="Description" name="description" />
    </div>
    <button class="btn btn-primary">Add Reference</button>
</form>
<div class="grid grid-2">
    @foreach(['Departments'=>$departments,'Source of Funds'=>$sourceOfFunds,'Classifications'=>$classifications,'Roles'=>$roles] as $title => $items)
        <div class="card">
            <h3>{{ $title }}</h3>
            <table class="table"><thead><tr><th>Name</th><th>Status</th></tr></thead><tbody>
            @foreach($items as $item)
                <tr><td>{{ $item->name }}</td><td>{{ $item->status ?? 'Active' }}</td></tr>
            @endforeach
            </tbody></table>
        </div>
    @endforeach
</div>
@endsection
