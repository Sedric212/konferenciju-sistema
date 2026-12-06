@extends('layouts.app')
@section('title', __('messages.home'))
@section('content')
<p class="eyebrow">{{ __('messages.portal') }}</p>
<h1>{{ __('messages.app_name') }}</h1>
@guest
<p class="lead">{{ __('messages.welcome_guest') }}</p>
<a class="btn btn-primary" href="{{ route('login') }}">{{ __('messages.login') }}</a>
<a class="btn btn-outline-primary" href="{{ route('register') }}">{{ __('messages.create_account') }}</a>
@endguest
@auth
<p class="lead">{{ __('messages.your_section') }}</p>
<div class="role-grid">
@foreach (['client','employee','admin'] as $role)
@if(auth()->user()->hasRole($role))
<a class="role-card" href="{{ route($role.'.index') }}"><small>0{{ $loop->iteration }}</small><h2>{{ __('messages.'.$role) }}</h2><p>{{ __('messages.'.$role.'_intro') }}</p><span aria-hidden="true">→</span></a>
@endif
@endforeach
</div>
@endauth
<p class="credit">{{ __('messages.student_name') }} · {{ __('messages.student_group') }}</p>
@endsection
