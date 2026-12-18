@extends('layouts.app')

@section('title', 'Konfirmasi Pesanan - SENDEN')
@section('body-class', 'dashboard-page')

@section('body')
<div class="dashboard-shell">
    <x-dashboard-sidebar active="shipments" />

    <main class="dashboard-main min-w-0">
        <header class="workspace-heading">
            <h1>Konfirmasi Pengiriman</h1>
            <p>Periksa kembali alamat, detail barang, dan rincian estimasi biaya sebelum membuat pesanan.</p>
        </header>

        <div class="confirmation-layout">
            <div class="confirmation-details">
                <section class="form-section confirmation-card">
                    <header class="form-section-heading">
                        <span class="form-section-icon form-section-icon--orange" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                <path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z" stroke="currentColor" stroke-width="1.8"/>
                                <circle cx="12" cy="9" r="2.4" stroke="currentColor" stroke-width="1.8"/>
                            </svg>
                        </span>
                        <div>
                            <h2>Rute &amp; Alamat Pengiriman</h2>
                            <p>Pastikan kurir dapat menemukan alamat dengan mudah.</p>
                        </div>
                    </header>
                    <div class="route-summary">
                        <article class="route-point">
                            <span class="route-marker route-marker--orange" aria-hidden="true"></span>
                            <div>
                                <small>Alamat Penjemputan</small>
                                <h3>{{ $shipment['origin_city'] }}</h3>
                                <p>{{ $shipment['sender_address'] }}</p>
                                <span>{{ $shipment['sender_name'] }} · {{ $shipment['sender_phone'] }}</span>
                            </div>
                        </article>
                        <span class="route-connector" aria-hidden="true"></span>
                        <article class="route-point">
                            <span class="route-marker route-marker--teal" aria-hidden="true"></span>
                            <div>
                                <small>Alamat Tujuan</small>
                                <h3>{{ $shipment['destination_city'] }}</h3>
                                <p>{{ $shipment['recipient_address'] }}</p>
                                <span>{{ $shipment['recipient_name'] }} · {{ $shipment['recipient_phone'] }}</span>
                            </div>
                        </article>
                    </div>
                </section>

                <section class="form-section confirmation-card">
                    <header class="form-section-heading">
                        <span class="form-section-icon form-section-icon--teal" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                <path d="m4 7 8-4 8 4v10l-8 4-8-4V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                <path d="m4.5 7.3 7.5 4 7.5-4M12 11.3V21" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <div>
                            <h2>Detail Barang &amp; Armada</h2>
                            <p>Informasi paket yang akan dikirim.</p>
                        </div>
                    </header>
                    <div class="shipment-detail-grid">
                        <div class="shipment-detail">
                            <span class="detail-symbol" aria-hidden="true">▣</span>
                            <div>
                                <small>Jenis &amp; Ukuran Barang</small>
                                <strong>{{ $shipment['item_type'] }} · {{ $shipment['item_weight'] }} kg ({{ $shipment['item_dimensions'] }})</strong>
                                <p>{{ $shipment['item_description'] }}</p>
                            </div>
                        </div>
                        <div class="shipment-detail">
                            <span class="detail-symbol detail-symbol--teal" aria-hidden="true">⌑</span>
                            <div>
                                <small>Kendaraan yang Dipilih</small>
                                <strong>SENDEN {{ ucfirst($shipment['vehicle']) }}</strong>
                                <p>Estimasi waktu: {{ $shipment['vehicle'] === 'motor' ? '1–2' : '1–3' }} hari.</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="form-section pricing-card" aria-labelledby="pricing-title">
                <header class="pricing-heading">
                    <h2 id="pricing-title">Rincian Estimasi Biaya</h2>
                    <p>Biaya dapat berubah setelah pengukuran barang.</p>
                </header>
                <dl class="pricing-list">
                    <div>
                        <dt>Tarif Dasar Antarkota</dt>
                        <dd>Rp{{ number_format($shipment['pricing']['base_fare'], 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt>Biaya Berat ({{ $shipment['item_weight'] }} kg)</dt>
                        <dd>Rp{{ number_format($shipment['pricing']['intercity_fee'], 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt>Proteksi Pengiriman</dt>
                        <dd>Rp{{ number_format($shipment['pricing']['protection_fee'], 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt>Biaya Layanan</dt>
                        <dd>Rp{{ number_format($shipment['pricing']['service_fee'], 0, ',', '.') }}</dd>
                    </div>
                </dl>
                <div class="pricing-total">
                    <span>Total Estimasi</span>
                    <strong>Rp{{ number_format($shipment['pricing']['total'], 0, ',', '.') }}</strong>
                </div>
                <div class="pricing-note">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M12 11v5m0-8h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <p>Biaya yang ditampilkan merupakan estimasi pengiriman berdasarkan jarak dan berat barang.</p>
                </div>
                <form action="{{ route('shipments.store') }}" method="POST">
                    @csrf
                    <button class="primary-button" type="submit">Buat Pesanan</button>
                </form>
                <a class="button-secondary pricing-edit" href="{{ route('shipments.create') }}">Kembali Edit</a>
            </aside>
        </div>
    </main>
</div>
@endsection
