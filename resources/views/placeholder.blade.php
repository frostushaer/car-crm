@extends('layouts.app')

@php
    $title = $title ?? 'Module Placeholder';
    $subTitle = 'This module is under construction';
@endphp

@section('content')
<div class="card p-4 text-center">
    <h3>{{ $title }}</h3>
    <p class="text-secondary-light">This page is a placeholder and will be implemented soon.</p>
</div>
@endsection
