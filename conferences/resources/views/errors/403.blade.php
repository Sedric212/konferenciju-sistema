@extends('layouts.app')
@section('title', '403')
@section('content')
    <h1>403</h1>
    <p>{{ __('messages.error_403') }}</p>
    <a href="{{ route('home') }}">{{ __('messages.back_home') }}</a>
@endsection
