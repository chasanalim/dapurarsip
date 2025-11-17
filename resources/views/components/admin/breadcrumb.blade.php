@php
    $breadcrumbs = App\Support\Breadcrumb::generate();
@endphp

@if(count($breadcrumbs) > 0)
<ul class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Home</a></li>
    @foreach($breadcrumbs as $index => $breadcrumb)
        @if($breadcrumb->url)
            <li class="breadcrumb-item"><a href="{{ $breadcrumb->url }}">{{ $breadcrumb->label }}</a></li>
        @else
            <li class="breadcrumb-item" aria-current="page">{{ $breadcrumb->label }}</li>
        @endif
    @endforeach
</ul>
@else
<ul class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Home</a></li>
</ul>
@endif
