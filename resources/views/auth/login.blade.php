@extends('layouts.auth')

@section('title', 'Login - SENDEN')

@section('visual-title')
    Selamat Datang<br>Kembali!
@endsection

@section('visual-description', 'Kirim barang antarkota jadi lebih mudah bersama SENDEN.')
@section('visual-footnote', 'Layanan pengangkutan barang antarkota terpercaya dengan armada motor dan mobil.')
@section('auth-title', 'Login ke Akun Anda')
@section('auth-description', 'Masuk untuk mulai membuat pesanan dan memantau pengiriman Anda.')

@section('auth-content')

    @if (session('status'))
        <div class="workspace-alert" role="status">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="workspace-alert workspace-alert--error" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div class="field-group">
            <label for="email">Email</label>
            <div class="field-control">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="3.5" y="5.5" width="17" height="13" rx="2.5" stroke="currentColor" stroke-width="1.7"/>
                    <path d="m5 7 7 5 7-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <input id="email" name="email" type="email" autocomplete="email" placeholder="nama@email.com" value="{{ old('email') }}" required>
            </div>
        </div>

        <div class="field-group">
            <label for="password">Password</label>
            <div class="field-control">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="5" y="10" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M8 10V7a4 4 0 1 1 8 0v3m-4 4v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi Anda" required>
                <button type="button" data-password-toggle="password" aria-label="Tampilkan password">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.7"/>
                        <circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.7"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="auth-options">
            <label>
                <input type="checkbox" name="remember" value="1">
                Ingat Saya
            </label>
            <a class="auth-link" href="{{ route('login') }}">Lupa password?</a>
        </div>

        <button class="primary-button" type="submit">Login</button>
    </form>

    <p class="auth-switch">
        Belum punya akun?
        <a class="auth-link" href="{{ route('register') }}">Daftar Sekarang</a>
    </p>

@endsection