@extends('layouts.app')
@section('title', '419')
@section('content')
    <h1>419</h1>
    <p>{{ __('messages.error_419') }}</p>
    <a href="{{ route('home') }}">{{ __('messages.back_home') }}</a>
@endsection
