@extends('layouts.app')

@section('content')
<div class="auth-wrapper">
    <div class="auth-container">
        <div class="auth-card" data-aos="fade-up" data-aos-duration="600">
            <h1 class="auth-title" data-aos="fade-down" data-aos-duration="500" data-aos-delay="100">Login</h1>
            <p class="auth-subtitle" data-aos="fade-up" data-aos-duration="500" data-aos-delay="150">Masuk ke akun Coolbozz Anda</p>

            @if ($errors->any())
                <div class="alert alert-error" data-aos="shake" data-aos-duration="400">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group" data-aos="fade-right" data-aos-duration="500" data-aos-delay="200">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group" data-aos="fade-right" data-aos-duration="500" data-aos-delay="250">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group checkbox-group" data-aos="fade-right" data-aos-duration="500" data-aos-delay="300">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Remember me</label>
                </div>

                <button type="submit" class="btn-login-submit" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="350">Login</button>

                <div class="auth-footer" data-aos="fade-up" data-aos-duration="500" data-aos-delay="400">
                    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
                    <p><a href="#">Lupa password?</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection