@extends('errors.layout')
@section('title', 'Sesi Anda sudah habis')
@section('code', '419')
@section('heading', 'Sesi Anda sudah habis')
@section('message')
    Halaman terlalu lama dibiarkan terbuka, jadi isian Anda <strong>belum terkirim</strong>.
    Kembali, muat ulang halaman, lalu kirim lagi. File yang diunggah (foto KTP/SIM, bukti bayar) perlu dipilih
    ulang.
@endsection

@section('icon')
    <svg class="error__sign" viewBox="0 0 48 48" aria-hidden="true">
        <circle class="error__sign-paper" cx="24" cy="22" r="17" />
        <path d="M24 12v10l7 4" />
        <path class="error__sign-accent" d="M24 5a17 17 0 0 1 17 17H24z" />
        <path d="M24 39v7" />
    </svg>
@endsection

@section('actions')
    <a class="btn btn--primary" href="{{ url()->previous() }}"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M19 12H5M11 6l-6 6 6 6" />
        </svg> Kembali ke halaman sebelumnya</a>
    <a class="btn btn--secondary" href="{{ url('/login') }}">Masuk lagi</a>
@endsection