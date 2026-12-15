@extends('layouts.admin')
@section('title', 'Update Distribution')
@section('content')
<x-page-header title="Update Distribution" subtitle="{{ $distribution->beneficiary->masterList->full_name }}" />
<form class="card" method="POST" action="{{ route('distributions.update', $distribution) }}">
    @csrf @method('PUT')
    <div class="grid grid-2">
        <x-form-select label="Release Status" name="release_status" :value="$distribution->release_status" :options="['Pending'=>'Pending','For Verification'=>'For Verification','Released'=>'Released','Cancelled'=>'Cancelled']" required />
        <x-form-input label="Released Amount" name="released_amount" type="number" :value="$distribution->released_amount" required />
    </div>
    <x-form-textarea label="Remarks" name="remarks" :value="$distribution->remarks" />
    <button class="btn btn-primary">Save Release Status</button>
</form>
@endsection
