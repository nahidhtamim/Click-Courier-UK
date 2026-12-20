@extends('layouts.app')

@section('title', 'Page expired - Click Courier UK')

@section('content')
    @include('partials.error', ['code' => 419, 'title' => 'Page expired', 'text' => 'This page was open for too long. Please go back, refresh and try again.'])
@endsection
