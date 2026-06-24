@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold text-success mb-4">📊 Data Tabular AgroTrace</h2>

    <ul class="nav nav-tabs mb-4" id="tableTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active fw-semibold text-success" id="pengepul-tab" data-bs-toggle="tab" data-bs-target="#pengepul-pane" type="button" role="tab">🏢 Pengepul</button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-semibold text-success" id="pasar-tab" data-bs-toggle="tab" data-bs-target="#pasar-pane" type="button" role="tab">🏪 Pasar</button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-semibold text-success" id="lahan-tab" data-bs-toggle="tab" data-bs-target="#lahan-pane" type="button" role="tab">🌱 Lahan</button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-semibold text-success" id="jalan-tab" data-bs-toggle="tab" data-bs-target="#jalan-pane" type="button" role="tab">🛣️ Jalan</button>
        </li>
    </ul>

    <div class="tab-content card border-0 shadow-sm p-4 bg-white" id="tableTabContent">

        <div class="tab-pane fade show active" id="pengepul-pane" role="tabpanel">
            <h4 class="mb-3 text-dark fw-bold">Daftar Pengepul</h4>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Nama Pengepul</th>
                            <th>Komoditas</th>
                            <th>Harga Beli</th>
                            <th>Kecamatan</th>
                            <th>Foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengepul as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $p->nama }}</td>
                            <td>{{ $p->komoditas }}</td>
                            <td>Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td>
                            <td>{{ $p->kecamatan ?? '-' }}</td>
                            <td>
                                @if($p->foto)
                                    <img src="{{ asset($p->foto) }}" width="60" class="rounded shadow-sm">
                                @else
                                    <span class="text-muted small">Tidak ada foto</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Belum ada data pengepul.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="pasar-pane" role="tabpanel">
            <h4 class="mb-3 text-dark fw-bold">Daftar Pasar</h4>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Nama Pasar</th>
                            <th>Jenis Pasar</th>
                            <th>Harga Jual</th>
                            <th>Kecamatan</th>
                            <th>Foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pasar as $index => $ps)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $ps->nama }}</td>
                            <td>{{ $ps->jenis_pasar }}</td>
                            <td>Rp {{ number_format($ps->harga_jual, 0, ',', '.') }}</td>
                            <td>{{ $ps->kecamatan ?? '-' }}</td>
                            <td>
                                @if($ps->foto)
                                    <img src="{{ asset($ps->foto) }}" width="60" class="rounded shadow-sm">
                                @else
                                    <span class="text-muted small">Tidak ada foto</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Belum ada data pasar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="lahan-pane" role="tabpanel">
            <h4 class="mb-3 text-dark fw-bold">Daftar Lahan Pertanian</h4>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Komoditas Utama</th>
                            <th>Luas (Ha)</th>
                            <th>Kecamatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lahan as $index => $lh)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $lh->komoditas }}</td>
                            <td>{{ $lh->luas_ha }} Ha</td>
                            <td>{{ $lh->kecamatan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">Belum ada data lahan pertanian.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="jalan-pane" role="tabpanel">
            <h4 class="mb-3 text-dark fw-bold">Daftar Ruas Jalan</h4>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Kondisi Jalan</th>
                            <th>Panjang (Km)</th>
                            <th>Kecamatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jalan as $index => $jl)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="badge {{ $jl->kondisi === 'Baik' ? 'bg-success' : ($jl->kondisi === 'Sedang' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                    {{ $jl->kondisi }}
                                </span>
                            </td>
                            <td>{{ $jl->panjang_km }} Km</td>
                            <td>{{ $jl->kecamatan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">Belum ada data ruas jalan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
