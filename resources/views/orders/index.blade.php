@extends('layouts.app')

@section('title', $activeTab === 'profile' ? 'Profil - SENDEN' : 'Riwayat Pesanan - SENDEN')
@section('body-class', 'dashboard-page')

@section('body')
<div class="dashboard-shell">
    <x-dashboard-sidebar :active="$activeTab === 'profile' ? 'profile' : 'orders'" />

    <main class="dashboard-main min-w-0">
        <header class="workspace-heading">
            @if ($activeTab === 'profile')
                <h1>Profil Saya</h1>
                <p>Kelola informasi akun dan lihat ringkasan profil SENDEN kamu.</p>
            @else
                <h1>Riwayat Pesanan</h1>
                <p>Pantau status, rute, dan detail setiap pengiriman kamu.</p>
            @endif
        </header>

        @if (session('status'))
            <div class="workspace-alert" role="status">{{ session('status') }}</div>
        @endif

        <nav class="workspace-tabs" aria-label="Navigasi akun">
            <a href="{{ route('orders.index') }}"
                class="{{ $activeTab === 'orders' ? 'is-active' : '' }}"
                @if ($activeTab === 'orders') aria-current="page" @endif>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 4h14v16H5z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                    <path d="M8 8h8M8 12h8m-8 4h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                Riwayat Pesanan
            </a>
            <a href="{{ route('profile') }}"
                class="{{ $activeTab === 'profile' ? 'is-active' : '' }}"
                @if ($activeTab === 'profile') aria-current="page" @endif>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M4.5 20c.7-3.2 3.3-5 7.5-5s6.8 1.8 7.5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                Profil
            </a>
        </nav>

        @if ($activeTab === 'orders')
            <section aria-label="Daftar pesanan">
                <div class="order-toolbar">
                    <label class="order-search">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7"/>
                            <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                        <input type="search" data-order-search placeholder="Cari nomor pesanan atau kota..." aria-label="Cari pesanan">
                    </label>

                    <div class="order-filters" role="group" aria-label="Filter status pesanan">
                        <button type="button" class="is-active" data-order-filter="all" aria-pressed="true">Semua</button>
                        <button type="button" data-order-filter="menunggu" aria-pressed="false">Menunggu</button>
                        <button type="button" data-order-filter="diproses" aria-pressed="false">Diproses</button>
                        <button type="button" data-order-filter="selesai" aria-pressed="false">Selesai</button>
                        <button type="button" data-order-filter="dibatalkan" aria-pressed="false">Dibatalkan</button>
                    </div>
                </div>

                <div class="order-grid">
                    @foreach ($orders as $order)
                        <article class="order-card"
                            data-order-card
                            data-order-status="{{ $order['status_key'] }}"
                            data-order-searchable="{{ strtolower($order['id'].' '.$order['origin_city'].' '.$order['destination_city'].' '.$order['vehicle']) }}">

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
                                    <path d="M2 8h19m-5-5 5 5-5 5"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"/>
                                </svg>
                                <strong>{{ $order['destination_city'] }}</strong>
                            </div>

                            <footer class="order-card-footer">
                                <span>
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        @if ($order['vehicle'] === 'Motor')
                                            <circle cx="6" cy="17" r="3" stroke="currentColor" stroke-width="1.7"/>
                                            <circle cx="18" cy="17" r="3" stroke="currentColor" stroke-width="1.7"/>
                                            <path d="m6 17 4-7h4l4 7h-5l-3-4m4-3h3"
                                                stroke="currentColor"
                                                stroke-width="1.7"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"/>
                                        @else
                                            <path d="M3 14h2l2-6h10l3 6h1v5h-2a2 2 0 0 1-4 0h-4a2 2 0 0 1-4 0H3v-5Z"
                                                stroke="currentColor"
                                                stroke-width="1.7"
                                                stroke-linejoin="round"/>
                                            <circle cx="7" cy="17" r="1" fill="currentColor"/>
                                            <circle cx="17" cy="17" r="1" fill="currentColor"/>
                                        @endif
                                    </svg>
                                    {{ $order['vehicle'] }}
                                    <span aria-hidden="true">·</span>
                                    {{ $order['date'] }}
                                </span>
                                <strong>Rp{{ number_format($order['price'], 0, ',', '.') }}</strong>
                            </footer>

                            @if ($order['status_key'] === 'menunggu')
                                <div class="order-actions">
                                    <a href="{{ route('shipments.edit', $order['database_id']) }}" class="button-secondary">
                                        Edit Pesanan
                                    </a>

                                    <form action="{{ route('shipments.destroy', $order['database_id']) }}"
                                        method="POST"
                                        class="order-action-form"
                                        onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="button-secondary order-delete-button">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>

                <div class="orders-empty" data-orders-empty @if (count($orders) > 0) hidden @endif>
                    <span class="orders-empty__icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M5 4h14v16H5z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                            <path d="M8 8h8M8 12h8m-8 4h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    @if (count($orders) > 0)
                        <h2 class="orders-empty__title">Pesanan tidak ditemukan</h2>
                        <p class="orders-empty__copy">Coba ubah kata pencarian atau pilih status lainnya.</p>
                    @else
                        <h2 class="orders-empty__title">Belum ada pesanan</h2>
                        <p class="orders-empty__copy">Pesanan pengiriman kamu akan tampil di sini setelah dibuat.</p>
                        <a class="primary-button orders-empty-action" href="{{ route('shipments.create') }}">Buat Pengiriman</a>
                    @endif
                </div>
            </section>
        @else
            <section class="profile-layout" aria-label="Informasi profil">
                <article class="profile-card profile-card--identity">
                    <span class="profile-avatar" aria-hidden="true">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/>
                            <path d="M4.5 20c.7-3.2 3.3-5 7.5-5s6.8 1.8 7.5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <span class="profile-member-badge">Anggota sejak {{ $profile['member_since'] }}</span>
                        <h2>{{ $profile['name'] }}</h2>
                        <p>{{ $profile['email'] }}</p>
                    </div>
                </article>

                <article class="profile-card">
                    <header class="profile-card-heading">
                        <h2>Informasi Akun</h2>
                        <p>Detail akun yang terhubung dengan layanan SENDEN.</p>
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
                            <dt>Nomor Telepon</dt>
                            <dd>{{ $profile['phone'] }}</dd>
                        </div>
                        <div>
                            <dt>Kota</dt>
                            <dd>{{ $profile['city'] }}</dd>
                        </div>
                    </dl>
                </article>

                <article class="profile-card profile-balance-card">
                    <span class="form-section-icon form-section-icon--orange" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                            <rect x="3.5" y="6" width="17" height="13" rx="2" stroke="currentColor" stroke-width="1.7"/>
                            <path d="M3.5 9h17m-5 5h2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <small>Saldo SENDEN</small>
                        <strong>Rp{{ number_format($profile['balance'], 0, ',', '.') }}</strong>
                    </div>
                    <a class="button-secondary" href="{{ route('shipments.create') }}">Buat Pengiriman</a>
                </article>
            </section>
        @endif
    </main>
</div>
@endsection
