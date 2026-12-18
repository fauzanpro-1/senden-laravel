@extends('layouts.app')

@section('body')
<main class="auth-page min-h-screen">
    <div class="auth-card">
        <aside class="auth-visual">
            <x-brand-mark />
            <div class="auth-artwork">
                <x-delivery-illustration />
            </div>
            <div class="auth-copy">
                <h1>@yield('visual-title')</h1>
                <p>@yield('visual-description')</p>
            </div>
            <p class="auth-footnote">@yield('visual-footnote')</p>
        </aside>

        <section class="auth-form-panel">
            <div class="auth-form-inner">
                <header class="auth-heading">
                    <h2>@yield('auth-title')</h2>
                    <p>@yield('auth-description')</p>
                </header>
                @yield('auth-content')
            </div>
        </section>
    </div>
</main>
@endsection
