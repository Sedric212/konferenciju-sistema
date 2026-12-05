@extends('layouts.app')

@section('title', __('messages.manage_users'))

@section('content')
    <h1>{{ __('messages.manage_users') }}</h1>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @foreach(['first_name', 'last_name', 'email', 'role', 'actions'] as $key)
                        <th>{{ __('messages.' . $key) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->last_name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @foreach($user->roles as $role)
                                {{ __('messages.' . $role->name) }}{{ $loop->last ? '' : ', ' }}
                            @endforeach
                        </td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user->id) }}">
                                {{ __('messages.edit') }}
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection