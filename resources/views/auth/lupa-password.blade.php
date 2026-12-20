@extends('layouts.auth')
@section('title', 'Lupa Password')
@section('description', 'Minta link untuk membuat password baru akun Goevetime.')
@section('content')
    {{-- ================================================================ --}}
    {{-- FORM MINTA LINK RESET                                            --}}
    {{-- ================================================================ --}}
    <section class="auth__card" aria-labelledby="auth-title">
        <header class="auth__head">
            <p class="eyebrow">Akun penyewa</p>
            <h1 class="auth__title" id="auth-title">Lupa password</h1>
            <p class="auth__lead">Masukkan email akun Anda. Kami kirim link untuk membuat password baru.</p>
        </header>

        {{-- @if (session('status'))
                 Pesan SAMA untuk email terdaftar maupun tidak, supaya tidak bisa dipakai
                 mengecek email siapa yang punya akun. Laravel bawaan membedakan keduanya
                 (passwords.user); di controller, kembalikan status ini untuk
                 Password::RESET_LINK_SENT dan Password::INVALID_USER. --}}
        <div class="notice notice--ok" role="status" hidden>
            <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M5 12l5 5 9-10" />
            </svg>
            <div class="notice__body">
                <p class="notice__title">Cek email Anda</p>
                {{-- DATA: session('status') --}}
                <p>Kalau email itu terdaftar, link untuk membuat password baru sudah kami kirim. Link berlaku <span
                        class="num">60 menit</span>. Cek juga folder spam.</p>
            </div>
        </div>
        {{-- @endif --}}

        {{-- Laravel: action="{{ route('password.email') }}" --}}
        <form class="auth__form" method="POST" action="/forgot-password">
            @csrf

            <div class="field">
                <label class="field__label" for="email">Email <span class="field__required"
                        aria-hidden="true">*</span></label>
                {{-- DATA: value = old('email') --}}
                <input class="field__input" type="email" id="email" name="email" autocomplete="email"
                    placeholder="nama@contoh.com" required autofocus>
                {{-- @error('email') — format salah, atau terlalu sering (passwords.throttled) --}}
                <p class="field__error" id="email-error" hidden>Tunggu <span class="num">60</span> detik sebelum meminta
                    link lagi.</p>
            </div>

            <button class="btn btn--primary btn--lg btn--block" type="submit">Kirim link reset</button>
        </form>

        {{-- Laravel: route('login') --}}
        <a class="auth__small-link auth__back" href="{{ route('login') }}">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M19 12H5M11 6l-6 6 6 6" />
            </svg>
            Kembali ke halaman masuk
        </a>
    </section>

    {{-- ================================================================ --}}
    {{-- PANEL SAMPING                                                    --}}
    {{-- ================================================================ --}}
    <aside class="auth__aside" aria-labelledby="aside-title">
        <h2 class="auth__aside-title" id="aside-title">Tidak bisa membuka email?</h2>
        <p>Hubungi petugas lewat WhatsApp. Sebutkan nama dan nomor HP yang terdaftar di akun.</p>
        <ul class="auth__benefits" role="list">
            <li class="auth__benefit">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <span>Petugas mencocokkan identitas Anda dengan KTP</span>
            </li>
            <li class="auth__benefit">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <span>Email akun bisa diganti setelah identitas cocok</span>
            </li>
            <li class="auth__benefit">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <span>Petugas tidak pernah meminta password Anda</span>
            </li>
        </ul>
        {{-- DATA: config('lajur.whatsapp') --}}
        <a class="btn btn--primary btn--block"
            href="https://wa.me/6281274001234?text=Halo%20Lajur%2C%20saya%20tidak%20bisa%20masuk%20ke%20akun"
            target="_blank" rel="noopener">WhatsApp <span class="num">0812-7400-1234</span><span class="visually-hidden">
                (tab baru)</span></a>
        <p class="auth__aside-note">Jam operasional: Senin–Sabtu <span class="num">07.00–21.00</span>, Minggu &amp; libur
            <span class="num">08.00–18.00</span>.</p>
    </aside>
@endsection
