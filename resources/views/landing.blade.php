@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <h1>Aplikasi Data Menteri Indonesia</h1>

    <p>
        Praktikum Cloud Computing: Laravel di AWS dengan Nginx, PHP, dan MySQL.
    </p>

    <p>
        Saat ini tercatat <strong>{{ $total }}</strong> menteri dalam basis data.
    </p>

    <a href="{{ route('menteri.index') }}">Lihat Data Menteri</a>
@endsection