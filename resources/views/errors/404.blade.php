@extends('layouts.app')

@section('title', 'Page not found - Click Courier UK')

@section('content')
    @include('partials.error', ['code' => 404, 'title' => 'Page not found', 'text' => 'The page you\'re looking for doesn\'t exist or has moved.'])
@endsection
