@props(['active' => 'dashboard'])

<aside class="dashboard-sidebar">
    <x-brand-mark :href="route('dashboard')" />

    <nav class="dashboard-nav" aria-label="Navigasi utama">

        <a class="{{ $active === 'dashboard' ? 'is-active' : '' }}"
           href="{{ route('dashboard') }}"
           @if ($active === 'dashboard') aria-current="page" @endif>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <rect x="4" y="4" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.7"/>
                <rect x="14" y="4" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.7"/>
                <rect x="4" y="14" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.7"/>
                <rect x="14" y="14" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.7"/>
            </svg>
            Dashboard
        </a>

        <a class="{{ $active === 'shipments' ? 'is-active' : '' }}"
           href="{{ route('shipments.create') }}"
           @if ($active === 'shipments') aria-current="page" @endif>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M3 15h2l2-6h9l3 6h2v4h-2a2 2 0 0 1-4 0H9a2 2 0 0 1-4 0H3v-4Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                <path d="M7 9 9 5h6l3 4m-10 6h.01M16 15h.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            Buat Pengiriman
        </a>

        <a class="{{ $active === 'orders' ? 'is-active' : '' }}"
           href="{{ route('orders.index') }}"
           @if ($active === 'orders') aria-current="page" @endif>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M5 4h14v16H5z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                <path d="M8 8h8M8 12h8m-8 4h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            Riwayat Pesanan
        </a>

        <a class="{{ $active === 'profile' ? 'is-active' : '' }}"
           href="{{ route('profile') }}"
           @if ($active === 'profile') aria-current="page" @endif>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/>
                <path d="M4.5 20c.7-3.2 3.3-5 7.5-5s6.8 1.8 7.5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            Profil
        </a>

    </nav>

    {{-- Logout --}}
    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit" class="logout-link">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M10 5H5v14h5m5-4 4-3-4-3m4 3H9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Logout
        </button>
    </form>

</aside>