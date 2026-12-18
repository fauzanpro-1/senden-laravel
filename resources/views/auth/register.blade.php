@extends('layouts.auth')

@section('title', 'Register - SENDEN')

@section('visual-title')
    Pengiriman Antarkota<br>Cepat &amp; Transparan
@endsection

@section('visual-description', 'Pilih motor untuk paket ringan atau mobil untuk muatan besar dengan estimasi biaya yang jelas sejak awal.')
@section('visual-footnote', 'Gratis pendaftaran akun untuk pengirim personal maupun bisnis.')
@section('auth-title', 'Buat Akun SENDEN')
@section('auth-description', 'Daftar sekarang dan nikmati kemudahan pengiriman barang.')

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

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="field-group">
            <label for="name">Nama Lengkap</label>
            <div class="field-control">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M5 20c0-3.5 2.8-6 7-6s7 2.5 7 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                <input id="name" name="name" type="text" autocomplete="name" placeholder="Contoh: Fauzan Pratama" value="{{ old('name') }}" required>
            </div>
        </div>

        <div class="field-group">
            <label for="email">Email</label>
            <div class="field-control">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="3.5" y="5.5" width="17" height="13" rx="2.5" stroke="currentColor" stroke-width="1.7"/>
                    <path d="m5 7 7 5 7-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                <input id="email" name="email" type="email" autocomplete="email" placeholder="nama@email.com" value="{{ old('email') }}" required>
            </div>
        </div>

        <div class="field-group">
            <label for="phone">Nomor HP</label>
            <div class="field-control">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="6" y="2.5" width="12" height="19" rx="2.5" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M10 18.5h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                <input id="phone" name="phone" type="tel" autocomplete="tel" placeholder="0812-3456-7890" value="{{ old('phone') }}" required>
            </div>
        </div>

        <div class="field-group">
            <label for="password">Password</label>
            <div class="field-control">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="5" y="10" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M8 10V7a4 4 0 1 1 8 0v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Minimal 8 karakter" required>
                <button type="button" data-password-toggle="password" aria-label="Tampilkan password">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.7"/>
                        <circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.7"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="field-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <div class="field-control">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="5" y="10" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M8 10V7a4 4 0 1 1 8 0v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Ulangi password Anda" required>
                <button type="button" data-password-toggle="password_confirmation" aria-label="Tampilkan password">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.7"/>
                        <circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.7"/>
                    </svg>
                </button>
            </div>
        </div>

        <button class="primary-button mt-5" type="submit">
            Daftar Sekarang
        </button>
    </form>

    <p class="auth-switch">
        Sudah punya akun?
        <a class="auth-link" href="{{ route('login') }}">Login</a>
    </p>

@endsection