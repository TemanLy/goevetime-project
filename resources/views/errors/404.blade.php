@extends('errors.layout')
@section('title', 'Halaman tidak ditemukan')
@section('code', '404')
@section('heading', 'Halaman tidak ditemukan')
@section('message', 'Link mungkin salah ketik, atau halamannya sudah dipindah. Kendaraan yang Anda cari mungkin masih ada di katalog.')

@section('icon')
  <svg class="error__sign" viewBox="0 0 48 48" aria-hidden="true">
    <rect class="error__sign-paper" x="7" y="7" width="34" height="34" rx="3"/>
    <path d="M24 35V19"/>
    <rect class="error__sign-accent" x="15" y="14" width="18" height="5" rx="1"/>
    <path d="M24 41v5"/>
  </svg>
@endsection

@section('actions')
  <a class="btn btn--primary" href="{{ url('/') }}">
    Ke beranda
    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
  </a>
  <a class="btn btn--secondary" href="{{ url('/katalog') }}">
    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/></svg>
    Cari kendaraan
  </a>
@endsection