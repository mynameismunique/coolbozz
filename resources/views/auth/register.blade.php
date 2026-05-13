@extends('layouts.app')

@section('content')
<div class="auth-wrapper">
    <div class="auth-container">
        <div class="auth-card" data-aos="fade-up" data-aos-duration="600">
            <h1 class="auth-title" data-aos="fade-down" data-aos-duration="500" data-aos-delay="100">Register</h1>
            <p class="auth-subtitle" data-aos="fade-up" data-aos-duration="500" data-aos-delay="150">Buat akun Coolbozz baru</p>

            @if ($errors->any())
                <div class="alert alert-error" data-aos="shake" data-aos-duration="400">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group" data-aos="fade-right" data-aos-duration="500" data-aos-delay="200">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="form-group" data-aos="fade-right" data-aos-duration="500" data-aos-delay="250">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group" data-aos="fade-right" data-aos-duration="500" data-aos-delay="300">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group" data-aos="fade-right" data-aos-duration="500" data-aos-delay="350">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn-login-submit" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="400">Register</button>

                <div class="auth-footer" data-aos="fade-up" data-aos-duration="500" data-aos-delay="450">
                    <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection