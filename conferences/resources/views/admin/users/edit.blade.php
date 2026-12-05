@extends('layouts.app')

@section('title', __('messages.edit_user'))

@section('content')
    <h1>{{ __('messages.edit_user') }}</h1>

    <form method="post" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <p>
            <label for="name">{{ __('messages.first_name') }}</label>
            <input class="form-control" id="name" name="name" type="text"
                   value="{{ old('name', $user->name) }}" maxlength="100" required>

            @error('name')
                <strong class="text-danger">{{ $message }}</strong>
            @enderror
        </p>

        <p>
            <label for="last_name">{{ __('messages.last_name') }}</label>
            <input class="form-control" id="last_name" name="last_name" type="text"
                   value="{{ old('last_name', $user->last_name) }}" maxlength="100" required>

            @error('last_name')
                <strong class="text-danger">{{ $message }}</strong>
            @enderror
        </p>

        <button class="btn btn-primary">{{ __('messages.save') }}</button>
    </form>

    <a href="{{ route('admin.users.index') }}">
        {{ __('messages.manage_users') }}
    </a>
@endsection