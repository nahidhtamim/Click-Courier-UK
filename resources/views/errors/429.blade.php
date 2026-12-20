@extends('layouts.app')

@section('title', 'Too many requests - Click Courier UK')

@section('content')
    @include('partials.error', ['code' => 429, 'title' => 'Too many requests', 'text' => 'Please wait a minute and try again.'])
@endsection
