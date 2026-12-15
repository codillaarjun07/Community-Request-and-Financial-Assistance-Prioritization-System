@extends('layouts.public')
@section('title', 'Application Submitted')
@section('content')
<div class="container" style="padding:40px 20px">
    <div class="card">
        <h1 style="color:var(--primary);margin-top:0">Application Submitted</h1>
        <p>Your request has been received and is now pending review by authorized LGU personnel.</p>
        @if (session('application_id'))
            <p class="muted">Reference number: <strong>{{ session('application_id') }}</strong></p>
        @endif
        <a class="btn btn-primary" href="{{ route('home') }}">Back to Home</a>
    </div>
</div>
@endsection
