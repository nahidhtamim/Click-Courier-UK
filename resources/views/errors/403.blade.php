@extends('layouts.app')

@section('title', 'Access denied - Click Courier UK')

@section('content')
    @include('partials.error', ['code' => 403, 'title' => 'Access denied', 'text' => 'You don\'t have permission to view this page.'])
@endsection
