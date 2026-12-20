@extends('errors.layout')
@section('title', 'Anda tidak punya akses ke halaman ini')
@section('code', '403')
@section('heading', 'Anda tidak punya akses ke halaman ini')
@section('message',
    'Halaman ini hanya untuk pemiliknya, misalnya pesanan milik akun lain atau halaman admin. Pastikan
    Anda masuk dengan akun yang benar.')
@section('icon')
    <svg class="error__sign" viewBox="0 0 48 48" aria-hidden="true">
        <circle class="error__sign-paper" cx="24" cy="22" r="17" />
        <rect class="error__sign-accent" x="13" y="19" width="22" height="6" rx="1" />
        <path d="M24 39v7" />
    </svg>
@endsection

@section('actions')
    <a class="btn btn--primary" href="{{url('/pesanan')}}">Ke pesanan saya <svg class="icon" viewBox="0 0 24 24"
            aria-hidden="true">
            <path d="M5 12h14M13 6l6 6-6 6" />
        </svg></a>
    <a class="btn btn--secondary" href="{{ url('/') }}">Ke beranda</a>
@endsection