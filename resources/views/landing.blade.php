@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="card roblox-box p-5">
                    <span class="badge bg-info text-dark fw-bold mb-3" style="display: inline-block; width: fit-content;">Platform Pemetaan Spasial</span>
                    <h1 class="fw-bold mb-4" style="font-size: 2.5rem; line-height: 1.2;">Kelola Data Pertanian dengan Peta Digital</h1>
                    <p class="text-secondary mb-4" style="font-size: 1.1rem;">Platform terintegrasi untuk memantau lahan pertanian, titik pengepul, pasar tani, dan jaringan akses jalan di Kabupaten Wonosobo secara real-time.</p>

                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <a href="{{ route('peta') }}" class="btn roblox-btn roblox-btn-primary btn-lg px-5">Buka Peta</a>
                        <a href="{{ route('tabel') }}" class="btn roblox-btn roblox-btn-accent btn-lg px-5">Lihat Data</a>
                    </div>

                    <div class="row gx-3 gy-3 mt-5">
                        <div class="col-sm-6">
                            <div class="card roblox-box p-4" style="background: linear-gradient(135deg, #FFD93D 0%, #FFC300 100%);">
                                <h5 class="mb-2 fw-bold" style="color: #1a1a1a;">Lahan</h5>
                                <p class="mb-0 text-dark">Kelola area pertanian dan komoditas unggulan.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card roblox-box p-4" style="background: linear-gradient(135deg, #6BCB77 0%, #4D996D 100%);">
                                <h5 class="mb-2 fw-bold" style="color: white;">Pengepul</h5>
                                <p class="mb-0" style="color: white;">Kelola titik penjemputan hasil panen.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card roblox-box p-4" style="background: linear-gradient(135deg, #FF6B9D 0%, #C44569 100%);">
                                <h5 class="mb-2 fw-bold" style="color: white;">Pasar</h5>
                                <p class="mb-0" style="color: white;">Pantau harga dan lokasi pasar tani.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card roblox-box p-4" style="background: linear-gradient(135deg, #00A4EF 0%, #0088CC 100%);">
                                <h5 class="mb-2 fw-bold" style="color: white;">Jalan</h5>
                                <p class="mb-0" style="color: white;">Analisis jaringan akses distribusi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card roblox-box p-5">
                    <h2 class="fw-bold mb-4" style="font-size: 1.8rem;">Mengapa AgroTrace?</h2>
                    <ul class="list-unstyled text-dark fs-6">
                        <li class="mb-3"><span class="fw-bold">Data Terpusat</span><br>Semua titik produksi, distribusi, dan pasar dalam satu platform.</li>
                        <li class="mb-3"><span class="fw-bold">Edit di Peta</span><br>Perbarui posisi lokasi, jalur, dan batas lahan secara langsung.</li>
                        <li class="mb-3"><span class="fw-bold">Laporan Visual</span><br>Informasi mudah dibaca dengan peta interaktif dan legend lengkap.</li>
                        <li class="mb-3"><span class="fw-bold">Akses Cepat</span><br>Interface intuitif untuk tim lapangan dan pengambil keputusan.</li>
                    </ul>
                    <div class="row g-3 mt-5">
                        <div class="col-sm-6">
                            <div class="card roblox-box p-4" style="background: linear-gradient(135deg, #00A4EF 0%, #0088CC 100%);">
                                <p class="mb-1 small" style="color: white;">Pengguna Aktif</p>
                                <h3 class="fw-bold mb-0" style="color: white;">120+</h3>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card roblox-box p-4" style="background: linear-gradient(135deg, #6BCB77 0%, #4D996D 100%);">
                                <p class="mb-1 small" style="color: white;">Area Terkelola</p>
                                <h3 class="fw-bold mb-0" style="color: white;">250 Ha</h3>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 p-4 roblox-box" style="background: #f0f2f5;">
                        <h5 class="fw-bold mb-3">Fitur Utama</h5>
                        <p class="mb-2">Visualisasi peta interaktif dengan layer dinamis</p>
                        <p class="mb-2">Manajemen data lapangan secara real-time</p>
                        <p class="mb-0">Pelaporan komoditas dan kondisi infrastruktur jalan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
