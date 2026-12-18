@extends('layouts.app')

@section('title', 'Admin Login | '.setting('site_name'))
@section('content')
<section class="section" style="background:linear-gradient(135deg,#fff,#ffe1ec);min-height:calc(100vh - 76px);display:grid;place-items:center;padding:50px 0">
    <div style="width:min(440px,92%);background:#fff;border-radius:20px;padding:38px;box-shadow:0 30px 70px rgba(156,47,98,.16)">
        <div class="text-center" style="margin-bottom:24px">
            <img src="{{ image_url(setting('site_logo'), 'images/Eventora_Calendar_Star_Logo.png') }}" alt="{{ setting('site_name', 'Eventora') }} logo" class="brand-logo" style="margin:0 auto 14px;width:56px;height:56px">
            <h1 style="font-size:1.8rem;margin-bottom:4px">Welcome back</h1>
            <p style="color:var(--muted);margin:0">Log in to manage your event website.</p>
        </div>
        @include('components.flash')
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field"><label for="email">Email address</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
            <div class="field"><label for="password">Password</label><input id="password" type="password" name="password" required></div>
            <div class="checkbox-row" style="margin-bottom:20px"><input type="checkbox" id="remember" name="remember" value="1"><label for="remember" style="margin:0;font-size:.85rem">Remember me</label></div>
            <button class="btn btn-primary" type="submit" style="width:100%">Log in to dashboard</button>
        </form>
        <div style="margin-top:20px;text-align:center"><a href="{{ route('home') }}">← Back to website</a></div>
    </div>
</section>
@endsection
