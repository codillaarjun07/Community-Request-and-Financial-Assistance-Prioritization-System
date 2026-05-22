@props(['title', 'subtitle' => null, 'action' => null])
<div class="page-title">
    <div>
        <h1>{{ $title }}</h1>
        @if ($subtitle)<div class="breadcrumb">{{ $subtitle }}</div>@endif
    </div>
    @if ($action)<div>{{ $action }}</div>@endif
</div>
