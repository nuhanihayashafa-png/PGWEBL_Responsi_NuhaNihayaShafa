@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold text-success mb-4">📊 Data Tabular AgroTrace</h2>

        <ul class="nav nav-tabs mb-4" id="tableTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active fw-semibold text-success" data-bs-toggle="tab" data-bs-target="#pengepul-pane"
                    type="button">🏢 Pengepul</button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-semibold text-success" data-bs-toggle="tab" data-bs-target="#pasar-pane"
                    type="button">🏪 Pasar</button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-semibold text-success" data-bs-toggle="tab" data-bs-target="#lahan-pane"
                    type="button">🌱 Lahan</button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-semibold text-success" data-bs-toggle="tab" data-bs-target="#jalan-pane"
                    type="button">🛣️ Jalan</button>
            </li>
        </ul>

        <div class="tab-content card border-0 shadow-sm p-4 bg-white">

            <div class="tab-pane fade show active" id="pengepul-pane">
                <h4 class="mb-3 text-dark fw-bold">Daftar Pengepul</h4>
                <div class="table-responsive">
                    {{-- ID ditambahkan di sini --}}
                    <table id="tabel-pengepul" class="table table-striped table-hover align-middle">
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
                                        @if ($p->foto)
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

            <div class="tab-pane fade" id="pasar-pane">
                <h4 class="mb-3 text-dark fw-bold">Daftar Pasar</h4>
                <div class="table-responsive">
                    <table id="tabel-pasar" class="table table-striped table-hover align-middle">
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
                                        @if ($ps->foto)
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

            <div class="tab-pane fade" id="lahan-pane">
                <h4 class="mb-3 text-dark fw-bold">Daftar Lahan Pertanian</h4>
                <div class="table-responsive">
                    <table id="tabel-lahan" class="table table-striped table-hover align-middle">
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
                                    <td colspan="4" class="text-center text-muted py-3">Belum ada data lahan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="jalan-pane">
                <h4 class="mb-3 text-dark fw-bold">Daftar Ruas Jalan</h4>
                <div class="table-responsive">
                    <table id="tabel-jalan" class="table table-striped table-hover align-middle">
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
                                        <span
                                            class="badge {{ $jl->kondisi === 'Baik' ? 'bg-success' : ($jl->kondisi === 'Sedang' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                            {{ $jl->kondisi }}
                                        </span>
                                    </td>
                                    <td>{{ $jl->panjang_km }} Km</td>
                                    <td>{{ $jl->kecamatan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Belum ada data jalan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    @endpush

    @push('scripts')
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
        <script>
            $(document).ready(function() {
                const commonOptions = {
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                    },
                    pageLength: 10,
                    lengthMenu: [[5, 10, 15, 25, 50], [5, 10, 15, 25, 50]],
                    pagingType: 'numbers',
                    info: true,
                    searching: true,
                    ordering: true,
                    autoWidth: false,
                    dom: "<'row align-items-center'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                        "<'table-responsive't>" +
                        "<'row align-items-center'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
                };

                $('#tabel-pengepul').DataTable(commonOptions);
                $('#tabel-pasar').DataTable(commonOptions);
                $('#tabel-lahan').DataTable(commonOptions);
                $('#tabel-jalan').DataTable(commonOptions);

                $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function() {
                    $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
                });
            });
        </script>
    @endpush
@endsection
