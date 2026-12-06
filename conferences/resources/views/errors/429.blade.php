@extends('layouts.app')
@section('title', '429')
@section('content')
    <h1>429</h1>
    <p>{{ __('messages.error_429') }}</p>
    <a href="{{ route('home') }}">{{ __('messages.back_home') }}</a>
@endsection
