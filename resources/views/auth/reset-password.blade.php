@extends('layouts.auth')
@section('title', 'Buat Password Baru')
@section('description', 'Buat password baru untuk akun Goevetime.')
@section('content')
    {{-- ================================================================ --}}
    {{-- FORM PASSWORD BARU                                               --}}
    {{-- ================================================================ --}}
    <section class="auth__card" aria-labelledby="auth-title">
        <header class="auth__head">
            <p class="eyebrow">Akun penyewa</p>
            <h1 class="auth__title" id="auth-title">Buat password baru</h1>
            <p class="auth__lead">Setelah disimpan, masuk dengan password baru ini.</p>
        </header>

        @error('email'){{-- — token kedaluwarsa / tidak valid (passwords.token)
             atau email tidak cocok dengan link --}}
        <div class="notice notice--warn" role="alert" >
            <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="8" />
                <path d="M12 8v4.5M12 16v.01" />
            </svg>
            <div class="notice__body">
                <p class="notice__title">{{ $message }}</p>
                <p>Link hanya berlaku <span class="num">60 menit</span> dan sekali pakai. Minta link baru, lalu buka dari
                    email terbaru.</p>
                {{-- Laravel: route('password.request') --}}
                <p><a href="{{ route('password.request') }}">Minta link baru</a></p>
            </div>
        </div>
        @enderror
        {{-- Nanti diganti: route('password.store') --}}
        <form class="auth__form" method="POST" action="{{ route('password.store') }}">
            @csrf
            {{-- DATA: $request->route('token') --}}
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="field">
                <label class="field__label" for="email">Email <span class="field__required"
                        aria-hidden="true">*</span></label>
                {{-- DATA: value = old('email', $request->email) — terisi dari link --}}
                <input class="field__input" type="email" id="email" name="email" autocomplete="username"
                    value="{{ old('email', request('email')) }}" required>
                @error('email')
                <p class="field__error" id="email-error"> {{ $message }}</p>
                @enderror
            </div>

            <div class="field" x-data="{ show: false }">
                <label class="field__label" for="password">Password baru <span class="field__required"
                        aria-hidden="true">*</span></label>
                <div class="field__group">
                    <input class="field__input" type="password" id="password" name="password" autocomplete="new-password"
                        minlength="8" aria-describedby="password-hint" required autofocus
                        :type="show ? 'text' : 'password'">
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
                <p class="field__hint" id="password-hint">Minimal <span class="num">8</span> karakter, campur huruf dan
                    angka.</p>
                @error('password')
                <p class="field__error" id="password-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field" x-data="{ show: false }">
                <label class="field__label" for="password_confirmation">Ulangi password baru <span class="field__required"
                        aria-hidden="true">*</span></label>
                <div class="field__group">
                    <input class="field__input" type="password" id="password_confirmation" name="password_confirmation"
                        autocomplete="new-password" minlength="8" required :type="show ? 'text' : 'password'">
                    {{-- Tombol lihat password hanya muncul kalau JS jalan --}}
                    <button class="field__reveal" type="button" hidden :hidden="false"
                        :aria-pressed="show.toString()" aria-controls="password_confirmation" @click="show = !show">
                        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z" />
                            <circle cx="12" cy="12" r="2.5" />
                        </svg>
                        <span x-text="show ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                        <span class="visually-hidden">password</span>
                    </button>
                </div>
                @error('password_confirmation'){{-- —Laravel:aturan'confirmed'difieldpassword --}}
                <p class="field__error" id="password_confirmation-error"> {{ $message }}</p>
                @enderror
            </div>

            <button class="btn btn--primary btn--lg btn--block" type="submit">Simpan password baru</button>
        </form>
    </section>

    {{-- ================================================================ --}}
    {{-- PANEL SAMPING                                                    --}}
    {{-- ================================================================ --}}
    <aside class="auth__aside" aria-labelledby="aside-title">
        <h2 class="auth__aside-title" id="aside-title">Password yang aman</h2>
        <ul class="auth__benefits" role="list">
            <li class="auth__benefit">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <span>Minimal <span class="num">8</span> karakter, campur huruf dan angka</span>
            </li>
            <li class="auth__benefit">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <span>Jangan pakai tanggal lahir, nomor HP, atau pelat kendaraan</span>
            </li>
            <li class="auth__benefit">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <span>Jangan sama dengan password email atau akun lain</span>
            </li>
        </ul>
        <p class="auth__aside-note">Link reset hanya bisa dipakai sekali. Kalau link ini kedaluwarsa, <a
                href="{{ route('password.request') }}">minta link baru</a>.</p>
    </aside>
@endsection
