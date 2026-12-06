<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') · {{ __('messages.app_name') }}</title>
<link rel="stylesheet" href="{{ mix('css/app.css') }}">
<script src="{{ mix('js/app.js') }}" defer></script>
</head>
<body>
<header><div class="shell topbar">
<a class="brand" href="{{ route('home') }}"><span aria-hidden="true">◉</span> {{ __('messages.app_name') }}</a>
<nav aria-label="{{ __('messages.navigation') }}">
@foreach (['home'=>'home','client'=>'client.index','employee'=>'employee.index','admin'=>'admin.index'] as $label=>$target)
@if($label === 'home' || (auth()->check() && auth()->user()->hasRole($label)))
<a href="{{ route($target) }}" @if(request()->routeIs($label, $label.'.*')) aria-current="page" @endif>{{ __('messages.'.$label) }}</a>
@endif
@endforeach
</nav>
@auth
    <div class="identity">
        {{ auth()->user()->name }} {{ auth()->user()->last_name }}

        <form class="inline" method="post" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-secondary" type="submit">
                {{ __('messages.logout') }}
            </button>
        </form>
    </div>
@else
    <a class="btn btn-sm btn-outline-primary" href="{{ route('register') }}">{{ __('messages.create_account') }}</a>
    <a class="btn btn-sm btn-outline-primary" href="{{ route('login') }}">
        {{ __('messages.login') }}
    </a>
@endauth
</div></header>
<main class="shell stage">
@if(session('status')) <p class="alert alert-success" role="status">{{ session('status') }}</p> @endif
@yield('content')
</main>
</body></html>
