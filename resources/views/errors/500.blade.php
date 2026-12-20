@extends('errors.layout')
@section('title', 'Terjadi gangguan di sistem kami')
@section('code', '500')
@section('heading', 'Terjadi gangguan di sistem kami')
@section('message')
    Ini bukan kesalahan Anda. Coba lagi dalam beberapa menit. <strong>Kalau sedang membayar, jangan transfer ulang</strong>:
    cek status di Pesanan saya, atau hubungi kami lewat WhatsApp.
@endsection

@section('icon')
    <svg class="error__sign" viewBox="0 0 48 48" aria-hidden="true">
        <rect class="error__sign-paper" x="5" y="14" width="38" height="10" rx="1" />
        <path class="error__sign-accent" d="M9 14h7l-6 10H5v-4zM23 14h7l-6 10h-7zM37 14h6v4l-4 6h-8z" />
        <rect x="5" y="14" width="38" height="10" rx="1" />
        <path d="M11 24v18M37 24v18M7 42h8M33 42h8" />
    </svg>
@endsection

@section('actions')
    <a class="btn btn--primary" href="{{ url()->current() }}"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M19 8a8 8 0 1 0 1 6" />
            <path d="M20 4v4h-4" />
        </svg> Coba lagi</a>
    <a class="btn btn--secondary"
        href="https://wa.me/6281274001234?text=Halo%20Goevetime%2C%20saya%20mendapat%20pesan%20gangguan%20sistem"
        target="_blank" rel="noopener"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M5 19l1.2-3.6A7.5 7.5 0 1 1 9 18.3z" />
        </svg> WhatsApp<span class="visually-hidden"> (tab baru)</span></a>
@endsection