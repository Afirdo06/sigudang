@extends('layout')
@section('title', 'Login')
@section('content')
<div class="row g-0 login-split">
    <div class="col-md-6 login-art">
        <span class="brand-tile align-self-start"><img src="{{ asset('logo-dkj.jpg') }}" alt="PT Dunia Kimia Jaya"></span>
        <h2>Sistem Gudang</h2>
        <p>Catat bahan masuk dan keluar, setujui transaksi, dan pantau stok di setiap plant.</p>
    </div>
    <div class="col-12 col-md-6 login-form-wrap">
        <div class="login-card">
            <div class="text-center mb-4 d-md-none login-mobile-logo">
                <img src="{{ asset('logo-dkj.jpg') }}" alt="PT Dunia Kimia Jaya">
                <h1 class="h4 fw-bold mt-2 mb-0" style="color: var(--ink)">Sistem Gudang</h1>
            </div>
            <h1 class="h4 fw-bold d-none d-md-block mb-1" style="color: var(--ink)">Masuk</h1>
            <p class="text-body-secondary d-none d-md-block mb-4">Gunakan akun yang diberikan admin.</p>
            @include('notices')
            @if (config('gudang.sso_only'))
                <a href="{{ config('gudang.sso_url') }}" class="btn btn-primary btn-lg w-100">Login lewat SSO</a>
            @else
                <form method="post" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" class="form-control form-control-lg" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password" class="form-control form-control-lg" autocomplete="current-password" required>
                    </div>
                    <button class="btn btn-primary btn-lg w-100">Login</button>
                </form>
                @if (config('gudang.sso_url'))
                    <div class="text-center mt-3"><a href="{{ config('gudang.sso_url') }}" class="btn btn-outline-primary w-100">Login lewat SSO</a></div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
