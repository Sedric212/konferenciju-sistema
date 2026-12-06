@extends('layouts.app')

@section('title', __('messages.login'))

@section('content')
    <h1>{{ __('messages.login') }}</h1>

    <form method="post" action="{{ route('login.store') }}">
        @csrf

        <p>
            <label for="email">{{ __('messages.email') }}</label>
            <input class="form-control" id="email" name="email" type="email"
                   value="{{ old('email') }}" autocomplete="username"
                   required autofocus>

            @error('email')
                <strong class="text-danger">{{ $message }}</strong>
            @enderror
        </p>

        <p>
            <label for="password">{{ __('messages.password') }}</label>
            <input class="form-control" id="password" name="password"
                   type="password" autocomplete="current-password" required>

            @error('password')
                <strong class="text-danger">{{ $message }}</strong>
            @enderror
        </p>

        <button class="btn btn-primary">
            {{ __('messages.login') }}
        </button>
    </form>
    <a href="{{ route('register') }}">{{ __('messages.create_account') }}</a>
@endsection