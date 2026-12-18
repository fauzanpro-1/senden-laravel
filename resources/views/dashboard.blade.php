@extends('layouts.app')

@section('title', 'Dashboard - SENDEN')
@section('body-class', 'dashboard-page')

@section('body')
<div class="dashboard-shell">
    <x-dashboard-sidebar active="dashboard" />

    <main class="dashboard-main min-w-0">
        <header class="dashboard-header">
            <div>
                <h1>Halo, Fauzan! <span aria-hidden="true">👋</span></h1>
                <p>Mau kirim barang ke mana hari ini?</p>
            </div>
            <div class="balance-card" aria-label="Saldo SENDEN Rp250.000">
                <div>
                    <small>Saldo SENDEN</small>
                    <strong>Rp250.000</strong>
                </div>
                <span class="balance-card__icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <rect x="4" y="6" width="16" height="13" rx="2" stroke="currentColor" stroke-width="1.7"/>
                        <path d="M4 9h16m-5 5h2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </span>
            </div>
        </header>

        <section aria-labelledby="delivery-title">
            <h2 class="section-title" id="delivery-title">Pilih Layanan Pengiriman</h2>
            <div class="service-grid">
                <article class="service-card">
                    <div class="service-art">
                        <svg viewBox="0 0 300 150" role="img" aria-label="Ilustrasi pengiriman paket dengan motor">
                            <path d="M53 109c-6-38 17-70 51-76 21-4 35 4 49 17 13-16 35-22 55-13 22 10 34 32 31 56-3 20-16 35-35 42H82c-17-5-27-12-29-26Z" fill="#A4DFD9"/>
                            <path d="M72 96c14-10 27-16 43-20l-5 36H72V96Zm137-25c13-6 22-8 34-7v48h-34V71Z" fill="#77C8C5"/>
                            <path d="M44 120h216" stroke="#799B91" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M100 104h47l18-20 32 3 19 18-11 9h-16a14 14 0 0 0-27 0h-18a14 14 0 0 0-27 0h-17v-10Z" fill="#087C83"/>
                            <path d="M130 94h19l13-14 25 2 13 12h-70Z" fill="#8AD6D1"/>
                            <circle cx="138" cy="114" r="12" fill="#273D4C"/>
                            <circle cx="188" cy="114" r="12" fill="#273D4C"/>
                            <circle cx="138" cy="114" r="6" fill="#D6F1EC"/>
                            <circle cx="188" cy="114" r="6" fill="#D6F1EC"/>
                            <path d="m161 81-11-15m7 19 19 2m-30-18-7 17m35-21 11 2" stroke="#FF8C52" stroke-width="3" stroke-linecap="round"/>
                            <path d="M138 65h34l-6-15h-18l-10 15Z" fill="#FF8C52"/>
                            <path d="M78 80h24v27H78z" fill="#F4A363"/>
                            <path d="M78 85h24" stroke="#D27A42" stroke-width="2"/>
                            <path d="M235 70v42" stroke="#359FA0" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="service-title-row">
                        <h3>Pengiriman Motor</h3>
                        <span class="service-weight">Maks. 20 kg</span>
                    </div>
                    <p class="service-description">Solusi praktis untuk pengiriman paket kecil hingga sedang.</p>
                    <div class="service-estimate">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        Estimasi pengiriman: 1–2 hari antar kota
                    </div>
                    <a class="service-button" href="{{ route('shipments.create', ['vehicle' => 'motor']) }}">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 16h2l2-6h7l3 6h1v3h-2a2 2 0 0 1-4 0h-3a2 2 0 0 1-4 0H5v-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                            <circle cx="9.5" cy="17.5" r="1" fill="currentColor"/>
                            <circle cx="16.5" cy="17.5" r="1" fill="currentColor"/>
                        </svg>
                        Pilih Motor
                    </a>
                </article>

                <article class="service-card">
                    <div class="service-art">
                        <svg viewBox="0 0 300 150" role="img" aria-label="Ilustrasi pengiriman barang dengan mobil van">
                            <path d="M43 101c-4-37 20-65 53-70 20-3 35 4 49 17 12-15 36-22 55-13 22 10 35 31 32 54-3 21-17 37-37 43H76c-19-5-31-15-33-31Z" fill="#A4DFD9"/>
                            <path d="M64 87c16-12 29-17 44-21v47H64V87Zm146-25c13-5 24-6 36-4v55h-36V62Z" fill="#77C8C5"/>
                            <path d="M38 120h226" stroke="#799B91" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M69 89h111l17-18h37c8 0 14 6 14 14v35H69V89Z" fill="#087C83"/>
                            <path d="M183 77h19l14-16h18v28h-51V77Z" fill="#8AD6D1"/>
                            <path d="M82 97h36v22H82zm43 0h37v22h-37z" fill="#29969A"/>
                            <path d="M198 87h30v32h-30z" fill="#E9A76B"/>
                            <path d="M204 93h17v20h-17zm-6 9h30" stroke="#D18B56" stroke-width="2"/>
                            <circle cx="104" cy="120" r="13" fill="#273D4C"/>
                            <circle cx="218" cy="120" r="13" fill="#273D4C"/>
                            <circle cx="104" cy="120" r="6" fill="#D6F1EC"/>
                            <circle cx="218" cy="120" r="6" fill="#D6F1EC"/>
                            <path d="M78 91h95m-92 7h30" stroke="#FF8C52" stroke-width="3" stroke-linecap="round"/>
                            <path d="M62 64c8-6 14-7 21-6m160 4 9 4" stroke="#FFF0C5" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="service-title-row">
                        <h3>Pengiriman Mobil</h3>
                        <span class="service-weight">Maks. 500 kg</span>
                    </div>
                    <p class="service-description">Cocok untuk barang berukuran besar dan pengiriman dalam jumlah banyak.</p>
                    <div class="service-estimate">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        Estimasi pengiriman: 1–3 hari antar kota
                    </div>
                    <a class="service-button service-button--teal" href="{{ route('shipments.create', ['vehicle' => 'mobil']) }}">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M3 8h12v10H3zM15 11h4l3 3v4h-7z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                            <circle cx="7" cy="19" r="2" stroke="currentColor" stroke-width="1.7"/>
                            <circle cx="18" cy="19" r="2" stroke="currentColor" stroke-width="1.7"/>
                        </svg>
                        Pilih Mobil
                    </a>
                </article>
            </div>
        </section>

        <section class="promo-banner" aria-label="Promo pengiriman">
            <div class="promo-content">
                <span class="promo-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="m4 13 8 8 9-9-8-8H5l-1 9Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <circle cx="8" cy="9" r="1.5" fill="currentColor"/>
                    </svg>
                </span>
                <div>
                    <h2>Promo Hemat Kirim Antarkota!</h2>
                    <p>Nikmati potongan ongkir Rp15.000 untuk pengiriman pertama kamu. Jadwalkan pengiriman sekarang.</p>
                </div>
            </div>
            <a class="promo-button" href="{{ route('shipments.create') }}">Kirim Sekarang</a>
        </section>

        <section aria-labelledby="benefits-title">
            <h2 class="section-title" id="benefits-title">Keunggulan Layanan SENDEN</h2>
            <div class="benefit-grid">
                <article class="benefit-card">
                    <span class="benefit-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none">
                            <rect x="3.5" y="5" width="17" height="14" rx="2" stroke="currentColor" stroke-width="1.7"/>
                            <path d="M7 9h10m-10 4h4m-4 3h7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <h3>Estimasi Biaya Transparan</h3>
                        <p>Lihat rincian tarif sebelum membuat pesanan tanpa biaya tersembunyi.</p>
                    </div>
                </article>
                <article class="benefit-card">
                    <span class="benefit-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none">
                            <path d="m12 3 7 3v5c0 4.5-2.8 7.6-7 10-4.2-2.4-7-5.5-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                            <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <div>
                        <h3>Armada &amp; Kurir Terpercaya</h3>
                        <p>Mitra terverifikasi untuk pengiriman aman hingga tujuan.</p>
                    </div>
                </article>
                <article class="benefit-card">
                    <span class="benefit-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none">
                            <path d="M5 19V9m7 10V5m7 14v-7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="5" cy="6" r="2" stroke="currentColor" stroke-width="1.7"/>
                            <circle cx="12" cy="19" r="2" stroke="currentColor" stroke-width="1.7"/>
                            <circle cx="19" cy="9" r="2" stroke="currentColor" stroke-width="1.7"/>
                        </svg>
                    </span>
                    <div>
                        <h3>Pantau Riwayat Mudah</h3>
                        <p>Cek status pengiriman dan riwayat transaksi dalam satu tempat.</p>
                    </div>
                </article>
            </div>
        </section>
    </main>
</div>
@endsection
