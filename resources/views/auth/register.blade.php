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
    <div class="field-group">
        <label for="name">Nama Lengkap</label>
        <div class="field-control">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/>
                <path d="M4.5 20c.7-3.2 3.3-5 7.5-5s6.8 1.8 7.5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            <input id="name" name="name" type="text" autocomplete="name" placeholder="Contoh: Fauzan Pratama">
        </div>
    </div>

    <div class="field-group">
        <label for="email">Email</label>
        <div class="field-control">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <rect x="3.5" y="5.5" width="17" height="13" rx="2.5" stroke="currentColor" stroke-width="1.7"/>
                <path d="m5 7 7 5 7-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <input id="email" name="email" type="email" autocomplete="email" placeholder="nama@email.com">
        </div>
    </div>

    <div class="field-group">
        <label for="phone">Nomor HP</label>
        <div class="field-control">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M7.2 3.8h9.6a2 2 0 0 1 2 2v12.4a2 2 0 0 1-2 2H7.2a2 2 0 0 1-2-2V5.8a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7"/>
                <path d="M10 17h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            <input id="phone" name="phone" type="tel" autocomplete="tel" placeholder="0812-3456-7890">
        </div>
    </div>

    <div class="field-group">
        <label for="password">Password</label>
        <div class="field-control">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <rect x="5" y="10" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.7"/>
                <path d="M8 10V7a4 4 0 1 1 8 0v3m-4 4v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Minimal 8 karakter">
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
                <path d="M8 10V7a4 4 0 1 1 8 0v3m-7 5 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Ulangi password Anda">
            <button type="button" data-password-toggle="password_confirmation" aria-label="Tampilkan password">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.7"/>
                    <circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.7"/>
                </svg>
            </button>
        </div>
    </div>

    <button class="primary-button mt-5" type="button">Daftar Sekarang</button>
    <p class="auth-switch">Sudah punya akun? <a class="auth-link" href="{{ route('login') }}">Login</a></p>
@endsection
