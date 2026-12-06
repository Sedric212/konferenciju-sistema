@extends('layouts.app')
@section('title', '404')
@section('content')
    <h1>404</h1>
    <p>{{ __('messages.error_404') }}</p>
    <a href="{{ route('home') }}">{{ __('messages.back_home') }}</a>
@endsection
