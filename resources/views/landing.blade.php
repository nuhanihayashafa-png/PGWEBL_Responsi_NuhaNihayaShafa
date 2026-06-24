@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row align-items-center gy-5">
            <div class="col-xl-7">
                <div class="roblox-box p-5" style="background: linear-gradient(145deg, #111827 0%, #1f2937 100%);">
                    <span class="badge bg-info text-dark fw-bold mb-3">Platform Pemetaan Pertanian</span>
                    <h1 class="text-white fw-bold display-5 mb-4" style="line-height: 1.05;">AgroTrace Wonosobo<br><span class="text-info">Pantau Lahan, Pasar, Pengepul, dan Jalan</span> dalam satu sistem.</h1>
                    <p class="text-secondary fs-5 mb-4">Aplikasi visual dan informatif untuk pengelolaan data pertanian, monitoring ketersediaan pasar, serta perencanaan jalur distribusi secara cepat dan akurat.</p>

                    <div class="d-flex flex-column flex-sm-row gap-3 mb-4">
                        <a href="{{ route('peta') }}" class="btn roblox-btn roblox-btn-primary btn-lg">Mulai Peta</a>
                        <a href="{{ route('tabel') }}" class="btn roblox-btn roblox-btn-accent btn-lg">Telusuri Data</a>
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-4">
                            <div class="roblox-box p-4 bg-white text-center">
                                <h3 class="fw-bold text-info mb-1">120+</h3>
                                <p class="mb-0 text-muted">Pengguna Aktif</p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="roblox-box p-4 bg-white text-center">
                                <h3 class="fw-bold text-success mb-1">250 Ha</h3>
                                <p class="mb-0 text-muted">Luas Terkelola</p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="roblox-box p-4 bg-white text-center">
                                <h3 class="fw-bold text-warning mb-1">4</h3>
                                <p class="mb-0 text-muted">Layer Utama</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="roblox-box p-4" style="background: #0f172a;">
                    <h2 class="text-white fw-bold mb-4">Ringkasan Cepat</h2>
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);">
                                <h5 class="text-info fw-bold mb-2">Lahan & Komoditas</h5>
                                <p class="text-secondary mb-0">Lihat detail lahan, komoditas, luas, dan produksi dalam satu tampilan.</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);">
                                <h5 class="text-success fw-bold mb-2">Pengepul & Distribusi</h5>
                                <p class="text-secondary mb-0">Pantau titik penjemputan panen dan rute distribusi yang efisien.</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);">
                                <h5 class="text-warning fw-bold mb-2">Pasar Tani</h5>
                                <p class="text-secondary mb-0">Periksa harga pasar, jenis pasar, dan lokasi dengan cepat.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-5">
            <div class="col-lg-4">
                <div class="roblox-box p-4 h-100">
                    <h4 class="fw-bold mb-3">Data Terpusat</h4>
                    <p class="text-muted">Kumpulkan semua informasi lapangan dalam satu sumber kebenaran untuk tim Anda.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="roblox-box p-4 h-100">
                    <h4 class="fw-bold mb-3">Pengelolaan Peta Interaktif</h4>
                    <p class="text-muted">Gunakan peta yang bisa diedit untuk memperbarui posisi titik dan jalur langsung dari browser.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="roblox-box p-4 h-100">
                    <h4 class="fw-bold mb-3">Laporan Visual</h4>
                    <p class="text-muted">Dapatkan insight cepat dari peta, statistik, dan lapisan data yang mudah dipahami.</p>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-5 align-items-center">
            <div class="col-lg-6">
                <div class="roblox-box p-5" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);">
                    <h3 class="text-white fw-bold mb-4">Misi Kami</h3>
                    <p class="text-secondary mb-4">Mendukung pengelolaan pertanian lokal dengan teknologi pemetaan yang sederhana, akurat, dan dapat diandalkan. AgroTrace membantu pengambil keputusan dan petani tetap terhubung dengan kondisi lapangan secara real-time.</p>
                    <a href="{{ route('peta') }}" class="btn roblox-btn roblox-btn-primary">Lihat Peta Sekarang</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="roblox-box p-5 bg-white">
                    <h3 class="fw-bold mb-3">Fitur Unggulan</h3>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><span class="fw-bold">• Dashboard intuitif</span><br><small class="text-muted">Mudah dipahami oleh pengguna baru maupun tim lapangan.</small></li>
                        <li class="mb-3"><span class="fw-bold">• Edit lokasi langsung</span><br><small class="text-muted">Perbarui data titik, jalur, dan area tanpa harus keluar dari peta.</small></li>
                        <li class="mb-3"><span class="fw-bold">• Statistik komoditas</span><br><small class="text-muted">Lihat ringkasan harga dan jenis komoditas secara sekilas.</small></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
