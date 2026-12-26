@extends('layouts.frontend')

@section('title', 'Akun Saya')
@section('description', 'Ubah data diri dan password akun Goevetime Anda.')

@push('styles')
    @vite('resources/css/pages/akun.css')
@endpush

@section('content')
    @php
        $user = $user ?? auth()->user();
        $totalBookings = $bookingStats['total'] ?? $user->bookings()->count();
        $activeBookings = $bookingStats['active'] ?? $user->bookings()->where('status', 'active')->count();
        $pendingBookings = $bookingStats['pending'] ?? $user->bookings()->where('status', 'pending')->count();
        $waNumber = preg_replace('/\D/', '', config('goevetime.whatsapp', '6281274001234'));
    @endphp

    <header class="page-head">
        <div class="container page-head__inner">
            <p class="page-head__eyebrow eyebrow">Akun · {{ $user->name }}</p>
            <h1 class="page-head__title">Akun saya</h1>
            <p class="page-head__lead">Data ini dipakai untuk mengisi form booking dan mengirim tiket. Ubah kapan saja.</p>
        </div>
    </header>

    <div class="container account">

        <div class="account__main">

            {{-- ================================================================ --}}
            {{-- 01 DATA DIRI                                                     --}}
            {{-- ================================================================ --}}
            <form class="account__form" method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')
                <section class="form-section" aria-labelledby="sec-profil">
                    <header class="form-section__head">
                        <span class="form-section__num num" aria-hidden="true">01</span>
                        <h2 class="form-section__title" id="sec-profil">Data diri</h2>
                        <p class="form-section__desc">Dipakai untuk pesanan berikutnya. Pesanan lama tetap memakai data saat
                            dipesan.</p>
                    </header>

                    @if (session('status') === 'profile-updated')
                        <div class="notice notice--ok" role="status">
                            <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12l5 5 9-10" />
                            </svg>
                            <div class="notice__body">
                                <p class="notice__title">Data diri tersimpan</p>
                            </div>
                        </div>
                    @endif

                    <div class="field">
                        <label class="field__label" for="name">Nama lengkap <span class="field__required"
                                aria-hidden="true">*</span></label>
                        <input class="field__input" type="text" id="name" name="name" autocomplete="name"
                            value="{{ old('name', $user->name) }}" aria-describedby="name-hint" required>
                        <p class="field__hint" id="name-hint">Samakan dengan KTP supaya serah terima lebih cepat.</p>
                        @error('name')
                            <p class="field__error" id="name-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-grid">
                        <div class="field">
                            <label class="field__label" for="phone">Nomor HP / WhatsApp <span class="field__required"
                                    aria-hidden="true">*</span></label>
                            <input class="field__input num" type="tel" id="phone" name="phone" autocomplete="tel"
                                inputmode="tel" value="{{ old('phone', $user->phone) }}" aria-describedby="phone-hint"
                                required>
                            <p class="field__hint" id="phone-hint">Tiket dan pengingat jadwal dikirim ke nomor ini.</p>
                            @error('phone')
                                <p class="field__error" id="phone-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="email">Email <span class="field__required"
                                    aria-hidden="true">*</span></label>
                            <input class="field__input" type="email" id="email" name="email" autocomplete="email"
                                value="{{ old('email', $user->email) }}" aria-describedby="email-hint" required>
                            <p class="field__hint" id="email-hint">Dipakai untuk masuk dan menerima link reset password.</p>
                            @error('email')
                                <p class="field__error" id="email-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <button class="btn btn--primary account__submit" type="submit">Simpan perubahan</button>
                </section>
            </form>

            {{-- ================================================================ --}}
            {{-- 02 GANTI PASSWORD                                                --}}
            {{-- ================================================================ --}}
            <form class="account__form" method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')
                <section class="form-section" aria-labelledby="sec-password">
                    <header class="form-section__head">
                        <span class="form-section__num num" aria-hidden="true">02</span>
                        <h2 class="form-section__title" id="sec-password">Ganti password</h2>
                        <p class="form-section__desc">Masukkan password lama dulu untuk memastikan ini memang Anda.</p>
                    </header>

                    @if (session('status') === 'password-updated')
                        <div class="notice notice--ok" role="status">
                            <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12l5 5 9-10" />
                            </svg>
                            <div class="notice__body">
                                <p class="notice__title">Password berhasil diganti</p>
                            </div>
                        </div>
                    @endif

                    <div class="field" x-data="{ show: false }">
                        <div class="account__label-row">
                            <label class="field__label" for="current_password">Password lama <span class="field__required"
                                    aria-hidden="true">*</span></label>
                            <a class="account__small-link" href="{{ route('password.request') }}">Lupa password lama?</a>
                        </div>
                        <div class="field__group">
                            <input class="field__input" type="password" id="current_password" name="current_password"
                                autocomplete="current-password" required :type="show ? 'text' : 'password'">
                            <button class="field__reveal" type="button" hidden :hidden="false"
                                :aria-pressed="show.toString()" aria-controls="current_password" @click="show = !show">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z" />
                                    <circle cx="12" cy="12" r="2.5" />
                                </svg>
                                <span x-text="show ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                                <span class="visually-hidden">password lama</span>
                            </button>
                        </div>
                        @error('current_password', 'updatePassword')
                            <p class="field__error" id="current_password-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-grid">
                        <div class="field" x-data="{ show: false }">
                            <label class="field__label" for="password">Password baru <span class="field__required"
                                    aria-hidden="true">*</span></label>
                            <div class="field__group">
                                <input class="field__input" type="password" id="password" name="password"
                                    autocomplete="new-password" minlength="8" aria-describedby="password-hint" required
                                    :type="show ? 'text' : 'password'">
                                <button class="field__reveal" type="button" hidden :hidden="false"
                                    :aria-pressed="show.toString()" aria-controls="password" @click="show = !show">
                                    <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z" />
                                        <circle cx="12" cy="12" r="2.5" />
                                    </svg>
                                    <span x-text="show ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                                    <span class="visually-hidden">password baru</span>
                                </button>
                            </div>
                            <p class="field__hint" id="password-hint">Minimal <span class="num">8</span> karakter,
                                campur huruf dan angka.</p>
                            @error('password', 'updatePassword')
                                <p class="field__error" id="password-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field" x-data="{ show: false }">
                            <label class="field__label" for="password_confirmation">Ulangi password baru <span
                                    class="field__required" aria-hidden="true">*</span></label>
                            <div class="field__group">
                                <input class="field__input" type="password" id="password_confirmation"
                                    name="password_confirmation" autocomplete="new-password" minlength="8" required
                                    :type="show ? 'text' : 'password'">
                                <button class="field__reveal" type="button" hidden :hidden="false"
                                    :aria-pressed="show.toString()" aria-controls="password_confirmation"
                                    @click="show = !show">
                                    <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z" />
                                        <circle cx="12" cy="12" r="2.5" />
                                    </svg>
                                    <span x-text="show ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                                    <span class="visually-hidden">ulangi password baru</span>
                                </button>
                            </div>
                            @error('password_confirmation', 'updatePassword')
                                <p class="field__error" id="password_confirmation-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <button class="btn btn--secondary account__submit" type="submit">Ganti password</button>
                </section>
            </form>
        </div>

        {{-- ================================================================ --}}
        {{-- RINGKASAN AKUN (komponen .summary)                               --}}
        {{-- ================================================================ --}}
        <aside class="account__aside" aria-label="Ringkasan akun">
            <section class="summary" aria-labelledby="account-summary-title">
                <h2 class="summary__title" id="account-summary-title">Ringkasan akun</h2>
                <dl class="summary__list">
                    <div class="summary__row">
                        <dt>Akun sejak</dt>
                        <dd class="num">{{ $user->created_at?->translatedFormat('M Y') }}</dd>
                    </div>
                    <div class="summary__row">
                        <dt>Total pesanan</dt>
                        <dd class="num">{{ $totalBookings }}</dd>
                    </div>
                    <div class="summary__row">
                        <dt>Sedang berjalan</dt>
                        <dd class="num">{{ $activeBookings }}</dd>
                    </div>
                    <div class="summary__row">
                        <dt>Menunggu bayar</dt>
                        <dd class="num">{{ $pendingBookings }}</dd>
                    </div>
                </dl>
                <a class="btn btn--secondary btn--block" href="{{ route('bookings.index') }}">Lihat pesanan saya</a>
                <p class="summary__hint">NIK, alamat, dan foto KTP/SIM tidak disimpan di akun. Semuanya diisi per pesanan
                    saat booking.</p>
                <p class="summary__note">
                    Ingin menghapus akun? Hubungi petugas lewat
                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Goevetime, saya ingin menghapus akun') }}"
                        target="_blank" rel="noopener">
                        WhatsApp<span class="visually-hidden"> (tab baru)</span>
                    </a>.
                    Riwayat pesanan tetap disimpan sebagai catatan transaksi.
                </p>
            </section>
        </aside>
    </div>
@endsection
