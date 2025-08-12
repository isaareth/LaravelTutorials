@extends('layouts.app')

@section('title', $viewData["title"])
@section('subtitle', $viewData["subtitle"])

@section('content')
<div class="text-center">
    <h3>{{ $viewData["message"] }}</h3>
</div>
@endsection
