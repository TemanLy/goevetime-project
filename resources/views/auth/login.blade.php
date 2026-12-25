@extends('layouts.auth')
@section('title', 'Masuk')
@section('description', 'Masuk ke akun Goevetime untuk melihat pesanan, tiket, dan status pembayaran.')
@section('content')
    {{-- ================================================================ --}}
    {{-- FORM MASUK                                                       --}}
    {{-- ================================================================ --}}
    @if (session('success'))
    <div x-data="{ open: true }" x-show="open">
        <div style="position:fixed; inset:0; z-index:999; background:rgba(0,0,0,.5); display:flex; align-items:center; justify-content:center; padding:16px;">
            <div role="alertdialog" style="background:#fff; color:#222; border-radius:12px; padding:24px; max-width:320px; text-align:center;">
                <p>{{ session('success') }}</p>
                <button type="button" class="btn btn--primary" @click="open = false">OK</button>
            </div>
        </div>
    </div>
@endif
    <section class="auth__card" aria-labelledby="auth-title">
        <header class="auth__head">
            <p class="eyebrow">Akun penyewa</p>
            <h1 class="auth__title" id="auth-title">Masuk</h1>
            <p class="auth__lead">Lihat pesanan, buka tiket, dan lanjutkan pembayaran yang tertunda.</p>
        </header>

        @if (str_contains(session('url.intended', ''), '/booking'))
             {{--Tamu menekan "Lanjut isi data" di detail -> middleware auth -> ke sini.
             Setelah masuk, redirect()->intended() mengembalikan ke form booking. --}}
        <div class="notice notice--pending" role="status">
            <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="8" />
                <path d="M12 11v5M12 8v.01" />
            </svg>
            <div class="notice__body">
                <p class="notice__title">Masuk dulu untuk melanjutkan pemesanan</p>
                <p>Setelah masuk, Anda kembali ke form booking dengan kendaraan dan tanggal yang sama. Belum punya akun? <a
                        href="{{ route('register') }}">Daftar</a> dulu.</p>
            </div>
        </div>
        @endif

        @if (session('status')) {{--— mis. setelah daftar atau reset password--}}
        <div class="notice notice--ok" role="status" >
            <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M5 12l5 5 9-10" />
            </svg>
            <div class="notice__body">
                {{-- DATA: session('status'), mis. "Akun berhasil dibuat. Silakan masuk." --}}
                <p>{{ session('status') }}</p>
            </div>
        </div>
        @endif

        @error('email'){{-- —gagalmasuk(Laravelmenaruhpesanauthdikeyemail) --}}
        <div class="notice notice--warn" role="alert" >
            <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="8" />
                <path d="M12 8v4.5M12 16v.01" />
            </svg>
            <div class="notice__body">
                <p class="notice__title"> {{$message}}</p>
                {{-- Laravel: route('password.request') --}}
                <p>Periksa lagi, atau gunakan <a href="{{ route('password.request') }}">lupa password</a>.</p>
            </div>
        </div>
        @enderror

        {{-- Laravel: action="{{ route('login') }}" --}}
        <form class="auth__form" method="POST" action="{{ route('login') }}">
            @csrf
            {{-- Satu login untuk semua: setelah berhasil, role `admin` -> /admin,
               role `customer` -> redirect()->intended('/') (mis. kembali ke /booking) --}}

            <div class="field">
                <label class="field__label" for="email">Email</label>
                
                <input class="field__input" type="email" id="email" name="email" autocomplete="username"
                    placeholder="nama@contoh.com" value = "{{ old('email') }}" required autofocus>
                @error('email')
                    <p class="field__error" id="email-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field" x-data="{ show: false }">
                <div class="auth__label-row">
                    <label class="field__label" for="password">Password</label>
                    {{-- Laravel: route('password.request') --}}
                    <a class="auth__small-link" href="{{ route('password.request') }}">Lupa password?</a>
                </div>
                <div class="field__group">
                    <input class="field__input" type="password" id="password" name="password"
                        autocomplete="current-password" required :type="show ? 'text' : 'password'">
                    {{-- Tombol lihat password hanya muncul kalau JS jalan --}}
                    <button class="field__reveal" type="button" hidden :hidden="false"
                        :aria-pressed="show.toString()" aria-controls="password" @click="show = !show">
                        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z" />
                            <circle cx="12" cy="12" r="2.5" />
                        </svg>
                        <span x-text="show ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                        <span class="visually-hidden">password</span>
                    </button>
                </div>
                @error('password')
                    <p class="field__error" id="password-error">{{ $message }}</p>
                @enderror
            </div>

            <label class="check">
                <input class="check__input" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                <span class="check__text">Ingat saya di perangkat ini</span>
            </label>

            <button class="btn btn--primary btn--lg btn--block" type="submit">Masuk</button>
        </form>
    </section>

    {{-- ================================================================ --}}
    {{-- PANEL SAMPING                                                    --}}
    {{-- ================================================================ --}}
    <aside class="auth__aside" aria-labelledby="aside-title">
        <h2 class="auth__aside-title" id="aside-title">Belum punya akun?</h2>
        <p>Daftar sekali, lalu semua tiket dan riwayat sewa tersimpan di satu tempat.</p>
        <ul class="auth__benefits" role="list">
            <li class="auth__benefit">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <span>Tiket dan kode booking bisa dibuka kapan saja</span>
            </li>
            <li class="auth__benefit">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <span>Nama, nomor HP, dan email terisi otomatis saat booking</span>
            </li>
            <li class="auth__benefit">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <span>Pantau status bayar, verifikasi, dan jadwal kembali</span>
            </li>
        </ul>
        {{-- Laravel: route('register') --}}
        <a class="btn btn--primary btn--block" href="{{ route('register') }}">Daftar akun baru</a>
        <p class="auth__aside-note">Akun dibutuhkan untuk memesan, supaya tiket, pembayaran, dan riwayat sewa tersimpan di
            satu tempat.</p>
    </aside>
@endsection
