@extends('layouts.app')

@section('title', 'Form Pengiriman - SENDEN')
@section('body-class', 'dashboard-page')

@section('body')
<div class="dashboard-shell">
    <x-dashboard-sidebar active="shipments" />

    <main class="dashboard-main min-w-0">
        <header class="workspace-heading">
            <h1>Form Pengiriman Barang</h1>
            <p>Lengkapi informasi pengirim, penerima, dan detail barang untuk menghitung estimasi biaya pengiriman.</p>
        </header>

        @if (session('status'))
            <div class="workspace-alert" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="workspace-alert workspace-alert--error" role="alert">
                Periksa kembali data pengiriman. Pastikan semua informasi sudah diisi dengan benar.
            </div>
        @endif

        <form action="{{ route('shipments.confirm') }}" method="POST" class="shipment-form">
            @csrf
            <section class="form-section" aria-labelledby="sender-section-title">
                <header class="form-section-heading">
                    <span class="form-section-icon form-section-icon--orange" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z" stroke="currentColor" stroke-width="1.8"/>
                            <circle cx="12" cy="9" r="2.4" stroke="currentColor" stroke-width="1.8"/>
                        </svg>
                    </span>
                    <div>
                        <h2 id="sender-section-title">Bagian A — Informasi Pengirim</h2>
                        <p>Titik penjemputan barang dari kurir SENDEN.</p>
                    </div>
                </header>

                <div class="form-field-grid">
                    <div class="form-field">
                        <label for="origin_city">Kota Asal</label>
                        <select id="origin_city" name="origin_city" required>
                            @foreach (['Jakarta Selatan', 'Jakarta Pusat', 'Tangerang', 'Bandung', 'Semarang', 'Bogor', 'Bekasi', 'Cirebon'] as $city)
                                <option value="{{ $city }}" @selected(old('origin_city', $shipmentDraft['origin_city'] ?? 'Jakarta Selatan') === $city)>{{ $city }}</option>
                            @endforeach
                        </select>
                        @error('origin_city') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field">
                        <label for="sender_name">Nama Pengirim</label>
                        <input id="sender_name" name="sender_name" type="text" value="{{ old('sender_name', $shipmentDraft['sender_name'] ?? 'Fauzan Pratama') }}" autocomplete="name" maxlength="100" required>
                        @error('sender_name') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field form-field--full">
                        <label for="sender_address">Alamat Penjemputan</label>
                        <textarea id="sender_address" name="sender_address" rows="2" maxlength="500" required>{{ old('sender_address', $shipmentDraft['sender_address'] ?? 'Jl. Kemang Raya No. 48, Bangka, Mampang Prapatan, Jakarta Selatan 12730') }}</textarea>
                        @error('sender_address') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field">
                        <label for="sender_phone">Nomor HP Pengirim</label>
                        <input id="sender_phone" name="sender_phone" type="tel" value="{{ old('sender_phone', $shipmentDraft['sender_phone'] ?? '0812-3456-7890') }}" autocomplete="tel" maxlength="20" required>
                        @error('sender_phone') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>

            <section class="form-section" aria-labelledby="recipient-section-title">
                <header class="form-section-heading">
                    <span class="form-section-icon form-section-icon--teal" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z" stroke="currentColor" stroke-width="1.8"/>
                            <circle cx="12" cy="9" r="2.4" stroke="currentColor" stroke-width="1.8"/>
                        </svg>
                    </span>
                    <div>
                        <h2 id="recipient-section-title">Bagian B — Informasi Penerima</h2>
                        <p>Alamat tujuan pengantaran barang antarkota.</p>
                    </div>
                </header>

                <div class="form-field-grid">
                    <div class="form-field">
                        <label for="destination_city">Kota Tujuan</label>
                        <select id="destination_city" name="destination_city" required>
                            @foreach (['Bandung', 'Jakarta Selatan', 'Jakarta Pusat', 'Tangerang', 'Semarang', 'Bogor', 'Bekasi', 'Cirebon'] as $city)
                                <option value="{{ $city }}" @selected(old('destination_city', $shipmentDraft['destination_city'] ?? 'Bandung') === $city)>{{ $city }}</option>
                            @endforeach
                        </select>
                        @error('destination_city') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field">
                        <label for="recipient_name">Nama Penerima</label>
                        <input id="recipient_name" name="recipient_name" type="text" value="{{ old('recipient_name', $shipmentDraft['recipient_name'] ?? 'Nadia Kusuma') }}" autocomplete="off" maxlength="100" required>
                        @error('recipient_name') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field form-field--full">
                        <label for="recipient_address">Alamat Tujuan</label>
                        <textarea id="recipient_address" name="recipient_address" rows="2" maxlength="500" required>{{ old('recipient_address', $shipmentDraft['recipient_address'] ?? 'Jl. Djago Pakar Barat No. 12, Coblong, Kota Bandung 40135') }}</textarea>
                        @error('recipient_address') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field">
                        <label for="recipient_phone">Nomor HP Penerima</label>
                        <input id="recipient_phone" name="recipient_phone" type="tel" value="{{ old('recipient_phone', $shipmentDraft['recipient_phone'] ?? '0813-9876-5432') }}" autocomplete="off" maxlength="20" required>
                        @error('recipient_phone') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>

            <section class="form-section" aria-labelledby="item-section-title">
                <header class="form-section-heading">
                    <span class="form-section-icon form-section-icon--cream" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="m4 7 8-4 8 4v10l-8 4-8-4V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="m4.5 7.3 7.5 4 7.5-4M12 11.3V21M8 5l8 4" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <div>
                        <h2 id="item-section-title">Bagian C — Detail Barang</h2>
                        <p>Spesifikasi paket dan pilihan armada pengangkutan.</p>
                    </div>
                </header>

                <div class="form-field-grid">
                    <div class="form-field">
                        <label for="item_type">Jenis Barang</label>
                        <select id="item_type" name="item_type" required>
                            @foreach (['Elektronik', 'Dokumen', 'Pakaian', 'Makanan', 'Perlengkapan Rumah', 'Lainnya'] as $type)
                                <option value="{{ $type }}" @selected(old('item_type', $shipmentDraft['item_type'] ?? 'Elektronik') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('item_type') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field">
                        <label for="item_weight">Berat atau Ukuran Barang</label>
                        <div class="input-with-suffix">
                            <input id="item_weight" name="item_weight" type="number" step="0.1" min="0.1" max="{{ old('vehicle', $selectedVehicle) === 'motor' ? 20 : 500 }}" value="{{ old('item_weight', $shipmentDraft['item_weight'] ?? '8') }}" required>
                            <span>kg</span>
                        </div>
                        @error('item_weight') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field">
                        <label for="item_dimensions">Dimensi Paket</label>
                        <input id="item_dimensions" name="item_dimensions" type="text" value="{{ old('item_dimensions', $shipmentDraft['item_dimensions'] ?? '35 x 25 x 20 cm') }}" maxlength="80" placeholder="Panjang x lebar x tinggi" required>
                        @error('item_dimensions') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-field form-field--full">
                        <label for="item_description">Deskripsi Barang</label>
                        <input id="item_description" name="item_description" type="text" value="{{ old('item_description', $shipmentDraft['item_description'] ?? '1 unit monitor kerja dalam dus dan dilindungi bubble wrap') }}" maxlength="500" required>
                        @error('item_description') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <fieldset class="vehicle-fieldset form-field--full">
                        <legend>Pilihan Kendaraan</legend>
                        <div class="vehicle-options">
                            <label class="vehicle-option {{ old('vehicle', $selectedVehicle) === 'motor' ? 'is-selected' : '' }}">
                                <input type="radio" name="vehicle" value="motor" data-vehicle-max="20" @checked(old('vehicle', $selectedVehicle) === 'motor') required>
                                <span class="vehicle-option__icon vehicle-option__icon--orange" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                        <circle cx="6" cy="17" r="3" stroke="currentColor" stroke-width="1.7"/>
                                        <circle cx="18" cy="17" r="3" stroke="currentColor" stroke-width="1.7"/>
                                        <path d="m6 17 4-7h4l4 7h-5l-3-4m4-3h3m-2-2 2 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="vehicle-option__copy">
                                    <strong>Motor</strong>
                                    <small>Paket kecil-sedang · Maks. 20 kg</small>
                                </span>
                            </label>
                            <label class="vehicle-option {{ old('vehicle', $selectedVehicle) === 'mobil' ? 'is-selected' : '' }}">
                                <input type="radio" name="vehicle" value="mobil" data-vehicle-max="500" @checked(old('vehicle', $selectedVehicle) === 'mobil')>
                                <span class="vehicle-option__icon vehicle-option__icon--teal" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                        <path d="M3 14h2l2-6h10l3 6h1v5h-2a2 2 0 0 1-4 0h-4a2 2 0 0 1-4 0H3v-5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                                        <path d="m8 8-1 6h11l-2-6" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                                        <circle cx="7" cy="17" r="1" fill="currentColor"/>
                                        <circle cx="17" cy="17" r="1" fill="currentColor"/>
                                    </svg>
                                </span>
                                <span class="vehicle-option__copy">
                                    <strong>Mobil</strong>
                                    <small>Barang besar &amp; banyak · Maks. 500 kg</small>
                                </span>
                            </label>
                        </div>
                        @error('vehicle') <span class="field-error">{{ $message }}</span> @enderror
                    </fieldset>
                </div>
            </section>

            <div class="shipment-form-actions">
                <a class="button-secondary" href="{{ route('dashboard') }}">Kembali</a>
                <button class="primary-button shipment-next-button" type="submit">
                    Lanjutkan
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </form>
    </main>
</div>
@endsection
