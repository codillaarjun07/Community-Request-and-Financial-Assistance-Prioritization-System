@foreach (['success', 'info', 'error'] as $type)
    @if (session($type))
        <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }}">{{ session($type) }}</div>
    @endif
@endforeach
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please check the form.</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
