@extends('errors.layout')
@section('title', 'Goevetime sedang diperbarui')
@section('code', '503')
@section('heading', 'Goevetime sedang diperbarui')
@section('message')
    Kami sedang memperbarui sistem dan akan kembali sekitar pukul <span class="num">23.00 WIB</span>. Pesanan dan
    pembayaran Anda tetap aman tersimpan.
@endsection

@section('icon')
    <svg class="error__sign" viewBox="0 0 48 48" aria-hidden="true">
        {{-- Kerucut lalu lintas: sedang perawatan --}}

        <path class="error__sign-paper" d="M20 8h8l8 32H12z" />
        <path class="error__sign-accent" d="M17.5 18h13l2 8h-17z" />
        <path d="M20 8h8l8 32H12z" />
        <rect x="7" y="40" width="34" height="4" rx="1" />
    </svg>
@endsection

@section('actions')
    <a class="btn btn--primary" href="https://wa.me/6281274001234" target="_blank" rel="noopener"><svg class="icon"
            viewBox="0 0 24 24" aria-hidden="true">
            <path d="M5 19l1.2-3.6A7.5 7.5 0 1 1 9 18.3z" />
        </svg> Hubungi WhatsApp<span class="visually-hidden"> (tab baru)</span></a>
@endsection