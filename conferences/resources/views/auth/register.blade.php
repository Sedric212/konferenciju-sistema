@extends('layouts.app')
@section('title', __('messages.create_account'))
@section('content')
    <h1>{{ __('messages.create_account') }}</h1>
    <form method="post" action="{{ route('register.store') }}">
        @csrf
        @foreach(['name' => 'first_name', 'last_name' => 'last_name', 'email' => 'email', 'password' => 'password', 'password_confirmation' => 'password_confirmation'] as $field => $label)
            <p>
                <label for="{{ $field }}">{{ __('messages.' . $label) }}</label>
                <input class="form-control" id="{{ $field }}" name="{{ $field }}"
                       type="{{ str_starts_with($field, 'password') ? 'password' : ($field === 'email' ? 'email' : 'text') }}"
                       value="{{ str_starts_with($field, 'password') ? '' : old($field) }}"
                       autocomplete="{{ str_starts_with($field, 'password') ? 'new-password' : ($field === 'name' ? 'given-name' : ($field === 'last_name' ? 'family-name' : 'email')) }}"
                       required>
                @error($field)
                    <strong class="text-danger">{{ $message }}</strong>
                @enderror
            </p>
        @endforeach
        <button class="btn btn-primary">{{ __('messages.create_account') }}</button>
    </form>
    <a href="{{ route('login') }}">{{ __('messages.login') }}</a>
@endsection
