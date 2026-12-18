@extends('layouts.app')

@section('title', $activeTab === 'profile' ? 'Profil - SENDEN' : 'Riwayat Pesanan - SENDEN')
@section('body-class', 'dashboard-page')

@section('body')
<div class="dashboard-shell">
    <x-dashboard-sidebar :active="$activeTab" />

    <main class="dashboard-main min-w-0">
        <header class="workspace-heading">
            <h1>{{ $activeTab === 'profile' ? 'Profil Pengguna' : 'Riwayat Pesanan' }}</h1>
            <p>{{ $activeTab === 'profile' ? 'Kelola informasi akun SENDEN Anda.' : 'Pantau seluruh pengiriman antarkota Anda dan kelola informasi akun SENDEN.' }}</p>
        </header>

        <nav class="workspace-tabs" aria-label="Riwayat dan profil">
            <a class="{{ $activeTab === 'orders' ? 'is-active' : '' }}" href="{{ route('orders.index') }}" @if ($activeTab === 'orders') aria-current="page" @endif>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 4h14v16H5z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                    <path d="M8 8h8M8 12h8m-8 4h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                Riwayat Pesanan
            </a>
            <a class="{{ $activeTab === 'profile' ? 'is-active' : '' }}" href="{{ route('profile') }}" @if ($activeTab === 'profile') aria-current="page" @endif>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M4.5 20c.7-3.2 3.3-5 7.5-5s6.8 1.8 7.5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                Profil
            </a>
        </nav>

        @if (session('status'))
            <div class="workspace-alert" role="status">{{ session('status') }}</div>
        @endif

        @if ($activeTab === 'orders')
            <section aria-label="Daftar riwayat pesanan">
                <div class="order-toolbar">
                    <label class="order-search">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7"/>
                            <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                        <input type="search" placeholder="Cari ID pesanan atau kota tujuan..." aria-label="Cari ID pesanan atau kota tujuan" data-order-search>
                    </label>
                    <div class="order-filters" aria-label="Filter status pesanan">
                        <button class="is-active" type="button" data-order-filter="all" aria-pressed="true">Semua</button>
                        <button type="button" data-order-filter="menunggu" aria-pressed="false">Menunggu</button>
                        <button type="button" data-order-filter="diproses" aria-pressed="false">Diproses</button>
                        <button type="button" data-order-filter="selesai" aria-pressed="false">Selesai</button>
                        <button type="button" data-order-filter="dibatalkan" aria-pressed="false">Dibatalkan</button>
                    </div>
                </div>

                <div class="order-grid" data-order-list>
                    @foreach ($orders as $order)
                        <article class="order-card" data-order-card data-order-status="{{ $order['status_key'] }}" data-order-searchable="{{ strtolower($order['id'].' '.$order['origin_city'].' '.$order['destination_city'].' '.$order['vehicle']) }}">
                            <header class="order-card-header">
                                <span>{{ $order['id'] }}</span>
                                <span class="status-pill status-pill--{{ $order['status_key'] }}">
                                    <span aria-hidden="true"></span>
                                    {{ $order['status'] }}
                                </span>
                            </header>
                            <div class="order-route">
                                <strong>{{ $order['origin_city'] }}</strong>
                                <svg width="19" height="16" viewBox="0 0 24 16" fill="none" aria-hidden="true">
                                    <path d="M2 8h19m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <strong>{{ $order['destination_city'] }}</strong>
                            </div>
                            <footer class="order-card-footer">
                                <span>
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        @if ($order['vehicle'] === 'Motor')
                                            <circle cx="6" cy="17" r="3" stroke="currentColor" stroke-width="1.7"/>
                                            <circle cx="18" cy="17" r="3" stroke="currentColor" stroke-width="1.7"/>
                                            <path d="m6 17 4-7h4l4 7h-5l-3-4m4-3h3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        @else
                                            <path d="M3 14h2l2-6h10l3 6h1v5h-2a2 2 0 0 1-4 0h-4a2 2 0 0 1-4 0H3v-5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                                            <circle cx="7" cy="17" r="1" fill="currentColor"/>
                                            <circle cx="17" cy="17" r="1" fill="currentColor"/>
                                        @endif
                                    </svg>
                                    {{ $order['vehicle'] }} <span>·</span> {{ $order['date'] }}
                                </span>
                                <strong>Rp{{ number_format($order['price'], 0, ',', '.') }}</strong>
                            </footer>
                        </article>
                    @endforeach
                </div>
                <p class="orders-empty" data-orders-empty hidden>Tidak ada pesanan yang cocok dengan pencarian ini.</p>
            </section>
        @else
            <section class="profile-layout" aria-label="Informasi profil pengguna">
                <article class="profile-card profile-card--identity">
                    <div class="profile-avatar" aria-hidden="true">FP</div>
                    <div>
                        <span class="profile-member-badge">Pengguna SENDEN</span>
                        <h2>{{ $profile['name'] }}</h2>
                        <p>Member sejak {{ $profile['member_since'] }}</p>
                    </div>
                </article>

                <article class="profile-card">
                    <header class="profile-card-heading">
                        <div>
                            <h2>Informasi Pribadi</h2>
                            <p>Informasi akun yang digunakan untuk pengiriman.</p>
                        </div>
                    </header>
                    <dl class="profile-details">
                        <div>
                            <dt>Nama Lengkap</dt>
                            <dd>{{ $profile['name'] }}</dd>
                        </div>
                        <div>
                            <dt>Email</dt>
                            <dd>{{ $profile['email'] }}</dd>
                        </div>
                        <div>
                            <dt>Nomor HP</dt>
                            <dd>{{ $profile['phone'] }}</dd>
                        </div>
                        <div>
                            <dt>Kota Domisili</dt>
                            <dd>{{ $profile['city'] }}</dd>
                        </div>
                    </dl>
                </article>

                <article class="profile-card profile-balance-card">
                    <span class="form-section-icon form-section-icon--cream" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                            <rect x="3.5" y="5" width="17" height="14" rx="2" stroke="currentColor" stroke-width="1.7"/>
                            <path d="M4 9h16m-5 5h2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <small>Saldo SENDEN</small>
                        <strong>Rp{{ number_format($profile['balance'], 0, ',', '.') }}</strong>
                    </div>
                    <a class="button-secondary" href="{{ route('orders.index') }}">Lihat Riwayat</a>
                </article>
            </section>
        @endif
    </main>
</div>
@endsection
