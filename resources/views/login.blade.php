@extends('layout')
@section('title', 'Login')
@section('content')
<div class="login">
    <img src="{{ asset('logo-dkj.jpg') }}" alt="PT Dunia Kimia Jaya">
    <h1>Sistem Gudang</h1>
    @include('notices')
    <form method="post" action="{{ route('login') }}">
        @csrf
        <label>Email <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus></label>
        <label>Password <input type="password" name="password" autocomplete="current-password" required></label>
        <button>Login</button>
    </form>
    @if (config('gudang.sso_url'))
        <p style="margin-top:12px"><a href="{{ config('gudang.sso_url') }}">Login lewat SSO</a></p>
    @endif
</div>
@endsection
