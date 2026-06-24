@extends('layouts.app')

@section('content')
    <div class="container py-5">

        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-md-center p-3 mb-5 bg-white border border-2 border-dark rounded-4 shadow-sm">
            <div id="jam-realtime" class="fw-bold text-secondary text-uppercase small tracking-wider">Memuat waktu...</div>
            <div class="fw-bold text-dark mt-2 mt-md-0">
                @auth
                    Selamat bekerja kembali, <span class="text-decoration-underline">{{ Auth::user()->name }}</span>.
                @else
                    Mode peninjau aktif. Silakan masuk untuk memperbarui data.
                @endauth
            </div>
        </div>

        <div class="text-center my-5 py-4">
            <h1 class="display-3 fw-extrabold mb-3 text-dark" style="letter-spacing: -1.5px;">
                Sistem Pemetaan Komoditas <br><span class="text-success"
                    style="text-decoration: underline; text-decoration-color: #f4a261;">Kabupaten Wonosobo</span>
            </h1>
            <p class="text-secondary col-md-7 mx-auto fs-5 fw-medium mb-4">
                Platform spasial intuitif untuk memantau pergerakan rantai pasok hasil pertanian dari lahan, titik pengepul,
                hingga pusat pasar tani.
            </p>
            <a href="{{ route('peta') }}" class="btn btn-lg cartoon-btn px-5 py-3 fs-5">
                Jelajahi Peta Wilayah
            </a>
        </div>

        <div class="row g-4 mt-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="card text-center cartoon-box p-4 border-0" style="background-color: #f4a261; color: #1a1a1a;">
                    <h2 class="display-4 fw-extrabold mb-1">{{ $total_lahan }}</h2>
                    <p class="small text-uppercase fw-bold m-0 opacity-75">🌱 Total Lahan</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card text-center cartoon-box p-4 border-0" style="background-color: #e9c46a; color: #1a1a1a;">
                    <h2 class="display-4 fw-extrabold mb-1">{{ $total_pengepul }}</h2>
                    <p class="small text-uppercase fw-bold m-0 opacity-75">🏢 Pos Pengepul</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card text-center cartoon-box p-4 border-0" style="background-color: #a8dadc; color: #1a1a1a;">
                    <h2 class="display-4 fw-extrabold mb-1">{{ $total_pasar }}</h2>
                    <p class="small text-uppercase fw-bold m-0 opacity-75">🏪 Pasar Aktif</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card text-center cartoon-box p-4 border-0" style="background-color: #e76f51; color: #1a1a1a;">
                    <h2 class="display-4 fw-extrabold mb-1">{{ $total_jalan }}</h2>
                    <p class="small text-uppercase fw-bold m-0 opacity-75">🛣️ Jalur Jalan</p>
                </div>
            </div>
        </div>
    </div>
@endsection
