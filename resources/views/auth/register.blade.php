@extends('layouts.auth')
@section('title', 'Daftar')
@section('description', 'Buat akun Goevetime untuk menyimpan tiket, riwayat sewa, dan data penyewa.')
@section('content')
    {{-- ================================================================ --}}
    {{-- FORM DAFTAR                                                      --}}
    {{-- ================================================================ --}}
    <section class="auth__card" aria-labelledby="auth-title">
        <header class="auth__head">
            <p class="eyebrow">Akun penyewa</p>
            <h1 class="auth__title" id="auth-title">Daftar</h1>
            <p class="auth__lead">Cukup sekali. KTP dan SIM tetap diunggah saat booking, bukan sekarang.</p>
        </header>

        {{-- Laravel: action="{{ route('register') }}", value dari old() --}}
        <form class="auth__form" method="POST" action="{{ route('register') }}">
            @csrf   
                @if ($errors->any())
        <p class="field__error" role="alert">
            Ada beberapa kesalahan dalam formulir. Silakan periksa kembali dan coba lagi.
        </p>
    @endif

    

            <div class="field">
                <label class="field__label" for="name">Nama lengkap <span class="field__required"
                        aria-hidden="true">*</span></label>
                <input class="field__input" type="text" id="name" name="name" autocomplete="name"
                    placeholder="Sesuai KTP" value="{{ old('name') }}" required autofocus>
                @error('name')
                <p class="field__error" id="name-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label class="field__label" for="phone">Nomor HP / WhatsApp <span class="field__required"
                        aria-hidden="true">*</span></label>
                <input class="field__input" type="tel" id="phone" name="phone" autocomplete="tel" inputmode="tel" value="{{ old('phone') }}"
                    placeholder="0812xxxxxxxx" aria-describedby="phone-hint" required>
                <p class="field__hint" id="phone-hint">Tiket dan pengingat jadwal dikirim ke nomor ini.</p>
                
                @error('phone')
                    <p class="field__error" id="phone-error"> {{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label class="field__label" for="email">Email <span class="field__required"
                        aria-hidden="true">*</span></label>
                <input class="field__input" type="email" id="email" name="email" autocomplete="email" value="{{ old('email') }}"
                    placeholder="nama@contoh.com" required>
                @error('email')
                    <p class="field__error" id="email-error"> {{ $message }}</p>
                @enderror
                
            </div>

            <div class="field" x-data="{ show: false }">
                <label class="field__label" for="password">Password <span class="field__required"
                        aria-hidden="true">*</span></label>
                <div class="field__group">
                    <input class="field__input" type="password" id="password" name="password" autocomplete="new-password"
                        minlength="8" aria-describedby="password-hint" required :type="show ? 'text' : 'password'">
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
                <p class="field__error" id="password-error"> {{ $message }}</p>
                @enderror
            </div>

            <div class="field" x-data="{ show: false }">
                <label class="field__label" for="password_confirmation">Ulangi password <span class="field__required"
                        aria-hidden="true">*</span></label>
                <div class="field__group">
                    <input class="field__input" type="password" id="password_confirmation" name="password_confirmation"
                        autocomplete="new-password" minlength="8" required :type="show ? 'text' : 'password'">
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

            <div class="field">
                <label class="check">
                    <input class="check__input" type="checkbox" name="agree_terms" value="1" @checked(old('agree_terms')) required>
                    <span class="check__text">
                        <span>Saya setuju dengan <a href="{{ route('home') }}#syarat">syarat sewa</a> dan data saya dipakai untuk
                            keperluan pemesanan.</span>
                    </span>
                </label>
                @error('agree_terms')
                <p class="field__error" id="agree_terms-error"> {{ $message }}</p>
                @enderror
            </div>

            <button class="btn btn--primary btn--lg btn--block" type="submit">Buat akun</button>
        </form>
    </section>

    {{-- ================================================================ --}}
    {{-- PANEL SAMPING                                                    --}}
    {{-- ================================================================ --}}
    <aside class="auth__aside" aria-labelledby="aside-title">
        <h2 class="auth__aside-title" id="aside-title">Sudah punya akun?</h2>
        <p>Masuk untuk melihat pesanan dan tiket Anda.</p>
        {{-- Laravel: route('login') --}}
        <a class="btn btn--primary btn--block" href="{{ route('login') }}">Masuk</a>

        <h2 class="auth__aside-title auth__aside-title--sub">Data Anda dipakai untuk</h2>
        <ul class="auth__benefits" role="list">
            <li class="auth__benefit">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <span>Mengisi form booking otomatis</span>
            </li>
            <li class="auth__benefit">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <span>Mengirim tiket, pengingat bayar, dan jadwal kembali</span>
            </li>
            <li class="auth__benefit">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <span>Tidak dibagikan ke pihak lain dan tidak dipakai untuk promosi</span>
            </li>
        </ul>
        <p class="auth__aside-note">Akun dibutuhkan untuk memesan, supaya tiket, pembayaran, dan riwayat sewa tersimpan di
            satu tempat.</p>
    </aside>
@endsection
