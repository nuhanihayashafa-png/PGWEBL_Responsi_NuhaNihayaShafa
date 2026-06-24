@extends('layouts.app')

@section('content')
    <div class="position-absolute cartoon-box p-3"
        style="top: 95px; left: 20px; z-index: 1000; width: 320px; background: rgba(255, 255, 255, 0.95);">
        <h6 class="fw-800 text-dark mb-1">📊 AGROTRACE MONITORING</h6>
        <p class="text-muted mb-3" style="font-size: 11px; line-height: 1.4;">
            Sistem Geospasial Pelacakan Distribusi Logistik & Rantai Pasok Pertanian Komoditas Wonosobo.
        </p>
        <hr class="border-dark my-2" style="border-width: 2px;">

        <div class="row g-2 text-center text-dark" style="font-size: 12px;">
            <div class="col-6">
                <div class="p-2 border border-2 border-dark rounded-3 bg-light">
                    <span class="d-block fw-bold">🌱 Total Lahan</span>
                    <span id="stat-lahan" class="fw-800 fs-6">0</span> <span class="text-muted small">Unit</span>
                </div>
            </div>
            <div class="col-6">
                <div class="p-2 border border-2 border-dark rounded-3 bg-light">
                    <span class="d-block fw-bold">🏢 Pengepul</span>
                    <span id="stat-pengepul" class="fw-800 fs-6">0</span> <span class="text-muted small">Titik</span>
                </div>
            </div>
            <div class="col-6">
                <div class="p-2 border border-2 border-dark rounded-3 bg-light">
                    <span class="d-block fw-bold">🏪 Pasar Tani</span>
                    <span id="stat-pasar" class="fw-800 fs-6">0</span> <span class="text-muted small">Titik</span>
                </div>
            </div>
            <div class="col-6">
                <div class="p-2 border border-2 border-dark rounded-3 bg-light">
                    <span class="d-block fw-bold">🛣️ Jalur Akses</span>
                    <span id="stat-jalan" class="fw-800 fs-6">0</span> <span class="text-muted small">Km</span>
                </div>
            </div>
        </div>
    </div>

    <div id="map" class="border-top border-3 border-dark" style="height: calc(100vh - 76px); z-index: 1;"></div>

    <div class="modal fade" id="modalTambah" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content cartoon-box border-0">
                <div class="modal-header" style="background-color: #2a9d8f; border-bottom: 3px solid #1a1a1a;">
                    <h5 class="modal-title fw-bolder text-white" id="judulModal" style="letter-spacing: -0.5px;">✨ Tambah
                        Data</h5>
                    <button type="button" class="btn-close bg-white border border-2 border-dark rounded-circle"
                        data-bs-dismiss="modal" style="opacity: 1; padding: 0.5rem;"></button>
                </div>
                <div class="modal-body" id="isiModal">
                </div>
                <div class="modal-footer border-top border-2 border-dark" style="background-color: #f9f6f0;">
                    <button type="button" class="btn btn-light border-2 border-dark fw-bold rounded-3"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn cartoon-btn text-white px-4" id="btnSimpan"
                        style="background-color: #f4a261;">Simpan Data</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/terraformer/1.0.12/terraformer.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/terraformer-wkt-parser/1.2.1/terraformer-wkt-parser.min.js">
    </script>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // 1. Inisialisasi Peta - Wonosobo
        const map = L.map('map').setView([-7.3606, 109.9108], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // 2. Setup Layer Groups
        const layerPengepul = L.layerGroup();
        const layerPasar = L.layerGroup();
        const layerLahan = L.layerGroup();
        const layerJalan = L.layerGroup();

        const overlays = {
            '🏢 Pengepul': layerPengepul,
            '🏪 Pasar': layerPasar,
            '🌱 Lahan Pertanian': layerLahan,
            '🛣️ Jalan Akses': layerJalan,
        };
        L.control.layers(null, overlays, {
            collapsed: false
        }).addTo(map);

        // 3. Setup Leaflet Draw
        const drawnItems = new L.FeatureGroup().addTo(map);
        const drawControl = new L.Control.Draw({
            edit: {
                featureGroup: drawnItems
            },
            draw: {
                polygon: {
                    shapeOptions: {
                        color: '#2a9d8f',
                        weight: 3
                    }
                },
                polyline: {
                    shapeOptions: {
                        color: '#e76f51',
                        weight: 4
                    }
                },
                marker: true,
                circle: false,
                rectangle: false,
                circlemarker: false,
            }
        }).addTo(map);

        // 4. State Management (Penanda Aksi)
        let aksiSekarang = 'tambah';
        let idDataDiedit = null;
        let geomTersimpan = null;
        let tipeGeom = null;

        // Reset state jika modal ditutup
        document.getElementById('modalTambah').addEventListener('hidden.bs.modal', function() {
            aksiSekarang = 'tambah';
            idDataDiedit = null;
            geomTersimpan = null;
            drawnItems.clearLayers();

            // KEMBALIKAN TULISAN NAVBAR KE SEMULA
            const brandText = document.getElementById('brand-text');
            if (brandText) brandText.innerText = '🌱 AgroTrace.';
        });

        // 5. Tangkap event gambar di peta
        map.on(L.Draw.Event.CREATED, function(e) {
            drawnItems.clearLayers();
            drawnItems.addLayer(e.layer);

            const geojson = e.layer.toGeoJSON();
            geomTersimpan = JSON.stringify(geojson.geometry);
            tipeGeom = e.layerType;

            tampilkanModal(tipeGeom);
        });

        // 6. Fungsi Form Modal Dinamis
        function tampilkanModal(tipe, dataLama = null) {
            let judul = (aksiSekarang === 'edit') ? '✏️ Edit Data' : '✨ Tambah Data';
            let isi = '';

            if (tipe === 'marker' || tipe === 'pengepul' || tipe === 'pasar') {
                judul += ' Titik Lokasi';

                let komponenFoto = '';
                if (dataLama && dataLama.foto) {
                    komponenFoto = `
                        <div id="previewFotoContainer" class="mt-2 text-center">
                            <p class="small text-muted mb-1 fw-bold">Foto Saat Ini:</p>
                            <img id="imgPreview" src="${window.location.origin}/${dataLama.foto}" class="img-fluid rounded border border-2 border-dark" style="max-height: 120px; object-fit: cover;">
                        </div>`;
                } else {
                    komponenFoto = `
                        <div id="previewFotoContainer" class="mt-2 text-center d-none">
                            <img id="imgPreview" src="" class="img-fluid rounded border border-2 border-dark" style="max-height: 120px; object-fit: cover;">
                        </div>`;
                }

                isi = `
                    <label class="form-label fw-bold text-dark small">Jenis Fasilitas</label>
                    <select class="form-select mb-3 border-2 border-dark shadow-sm" id="jenisData" ${dataLama ? 'disabled' : ''}>
                        <option value="pengepul" ${dataLama && dataLama.jenis === 'pengepul' ? 'selected' : ''}>Pos Pengepul</option>
                        <option value="pasar" ${dataLama && dataLama.jenis === 'pasar' ? 'selected' : ''}>Pasar Tani</option>
                    </select>
                    <input type="text" class="form-control mb-3 border-2 border-dark shadow-sm" id="fNama" placeholder="Nama Lokasi..." value="${dataLama ? dataLama.nama : ''}" required>
                    <input type="text" class="form-control mb-3 border-2 border-dark shadow-sm" id="fKomoditas" placeholder="Komoditas / Jenis Pasar..." value="${dataLama ? dataLama.komoditas : ''}" required>
                    <input type="number" class="form-control mb-3 border-2 border-dark shadow-sm" id="fHarga" placeholder="Harga (Rp)..." value="${dataLama ? dataLama.harga : ''}" required>
                    <input type="text" class="form-control mb-3 border-2 border-dark shadow-sm" id="fKecamatan" placeholder="Kecamatan..." value="${dataLama ? dataLama.kecamatan : ''}">
                    <label class="form-label fw-bold text-dark small mt-1">Unggah Foto (Opsional)</label>
                    <input type="file" class="form-control border-2 border-dark shadow-sm" id="fFoto" accept="image/*" onchange="bacaPreviewFoto(this)">
                    ${komponenFoto}
                `;
            } else if (tipe === 'polygon' || tipe === 'lahan') {
                judul += ' Lahan Pertanian';
                isi = `
                    <input type="text" class="form-control mb-3 border-2 border-dark shadow-sm" id="fKomoditas" placeholder="Komoditas Utama (ex: Kentang)..." value="${dataLama ? dataLama.komoditas : ''}" required>
                    <input type="number" class="form-control mb-3 border-2 border-dark shadow-sm" step="0.1" id="fLuas" placeholder="Luas Area (Hektar)..." value="${dataLama ? dataLama.luas_ha : ''}" required>
                    <input type="text" class="form-control mb-3 border-2 border-dark shadow-sm" id="fKecamatan" placeholder="Kecamatan..." value="${dataLama ? dataLama.kecamatan : ''}">
                `;
            } else if (tipe === 'polyline' || tipe === 'jalan') {
                judul += ' Jalur Akses';
                isi = `
                    <select class="form-select mb-3 border-2 border-dark shadow-sm" id="fKondisi">
                        <option value="Baik" ${dataLama && dataLama.kondisi === 'Baik' ? 'selected' : ''}>Kondisi Baik</option>
                        <option value="Sedang" ${dataLama && dataLama.kondisi === 'Sedang' ? 'selected' : ''}>Kondisi Sedang</option>
                        <option value="Rusak" ${dataLama && dataLama.kondisi === 'Rusak' ? 'selected' : ''}>Kondisi Rusak</option>
                    </select>
                    <input type="number" class="form-control mb-3 border-2 border-dark shadow-sm" step="0.1" id="fPanjang" placeholder="Panjang Jalan (Km)..." value="${dataLama ? dataLama.panjang_km : ''}" required>
                    <input type="text" class="form-control border-2 border-dark shadow-sm" id="fKecamatan" placeholder="Kecamatan..." value="${dataLama ? dataLama.kecamatan : ''}">
                `;
            }

            document.getElementById('judulModal').textContent = judul;
            document.getElementById('isiModal').innerHTML = isi;

            const myModal = new bootstrap.Modal(document.getElementById('modalTambah'));
            myModal.show();
        }

        // 7. Simpan / Update Data
        document.getElementById('btnSimpan').addEventListener('click', function() {
            const formData = new FormData();
            formData.append('_token', csrfToken);

            if (geomTersimpan) formData.append('geom', geomTersimpan);

            let url = '';
            let jenisTarget = tipeGeom;

            if (tipeGeom === 'marker' || tipeGeom === 'pengepul' || tipeGeom === 'pasar') {
                const jenis = document.getElementById('jenisData').value;
                jenisTarget = jenis;
                url = `/${jenis}`;
                formData.append('nama', document.getElementById('fNama').value);
                formData.append('kecamatan', document.getElementById('fKecamatan').value);

                if (jenis === 'pasar') {
                    formData.append('jenis_pasar', document.getElementById('fKomoditas').value);
                    formData.append('harga_jual', document.getElementById('fHarga').value || 0);
                } else {
                    formData.append('komoditas', document.getElementById('fKomoditas').value);
                    formData.append('harga_beli', document.getElementById('fHarga').value || 0);
                }

                const foto = document.getElementById('fFoto');
                if (foto && foto.files[0]) formData.append('foto', foto.files[0]);

            } else if (tipeGeom === 'polygon' || tipeGeom === 'lahan') {
                url = '/lahan';
                jenisTarget = 'lahan';
                formData.append('komoditas', document.getElementById('fKomoditas').value);
                formData.append('luas_ha', document.getElementById('fLuas').value || 0);
                formData.append('kecamatan', document.getElementById('fKecamatan').value);

            } else if (tipeGeom === 'polyline' || tipeGeom === 'jalan') {
                url = '/jalan';
                jenisTarget = 'jalan';
                formData.append('kondisi', document.getElementById('fKondisi').value);
                formData.append('panjang_km', document.getElementById('fPanjang').value || 0);
                formData.append('kecamatan', document.getElementById('fKecamatan').value);
            }

            if (aksiSekarang === 'edit') {
                url = `${url}/${idDataDiedit}`;
                formData.append('_method', 'PUT');
            }

            const btn = document.getElementById('btnSimpan');
            btn.innerHTML = 'Menyimpan...';
            btn.disabled = true;

            fetch(url, {
                    method: 'POST',
                    body: formData
                })
                .then(res => {
                    if (!res.ok) throw new Error('Network error');
                    return res.json();
                })
                .then(data => {
                    bootstrap.Modal.getInstance(document.getElementById('modalTambah')).hide();

                    if (aksiSekarang === 'edit') {
                        tampilkanNotif('✏️ Data sukses diperbarui!', 'success');
                    } else {
                        tampilkanNotif('✨ Data baru sukses dipasang ke peta!', 'success');
                    }

                    muatSemuaLayer();
                })
                .catch(() => {
                    tampilkanNotif('❌ Gagal memproses data. Periksa kembali form isian Anda.', 'danger');
                })
                .finally(() => {
                    btn.innerHTML = 'Simpan Data';
                    btn.disabled = false;
                });
        });

        // 8. Format Popup Kartun Elegan
        function formatPopup(properties, layerType, id) {
            let elemenFoto = properties.foto ?
                `<div class="mb-2 text-center"><img src="${window.location.origin}/${properties.foto}" class="img-fluid rounded border border-2 border-dark shadow-sm" style="height: 120px; width: 100%; object-fit: cover;"></div>` :
                '';

            let konten =
                `<div class="p-1" style="font-family: 'Plus Jakarta Sans', sans-serif; min-width: 200px;">${elemenFoto}`;

            if (layerType === 'pengepul' || layerType === 'pasar') {
                let labelHarga = (layerType === 'pengepul') ? 'Harga Beli' : 'Harga Jual';
                konten += `
                    <h6 class="fw-bolder text-dark mb-1 fs-6">🏪 ${properties.nama}</h6>
                    <p class="small text-muted mb-1"><b class="text-dark">Komoditas:</b> ${properties.komoditas || properties.jenis_pasar}</p>
                    <p class="small text-muted mb-1"><b class="text-dark">${labelHarga}:</b> Rp ${Number(properties.harga_beli || properties.harga_jual).toLocaleString('id-ID')}</p>
                    <p class="small text-muted mb-2"><b class="text-dark">Kecamatan:</b> ${properties.kecamatan || '-'}</p>
                `;
            } else if (layerType === 'lahan') {
                konten += `
                    <h6 class="fw-bolder text-success mb-1 fs-6">🌱 Area Lahan</h6>
                    <p class="small text-muted mb-1"><b class="text-dark">Komoditas:</b> ${properties.komoditas}</p>
                    <p class="small text-muted mb-2"><b class="text-dark">Luas:</b> ${properties.luas_ha} Ha</p>
                `;
            } else if (layerType === 'jalan') {
                let badgeColor = properties.kondisi === 'Baik' ? 'bg-success' : (properties.kondisi === 'Sedang' ?
                    'bg-warning text-dark' : 'bg-danger');
                konten += `
                    <h6 class="fw-bolder text-primary mb-1 fs-6">🛣️ Jalur Akses</h6>
                    <p class="small text-muted mb-1"><b class="text-dark">Kondisi:</b> <span class="badge ${badgeColor}">${properties.kondisi}</span></p>
                    <p class="small text-muted mb-2"><b class="text-dark">Panjang:</b> ${properties.panjang_km} Km</p>
                `;
            }

            konten += `
                <div class="d-flex gap-2 mt-3 pt-3 border-top border-2 border-light">
                    <button onclick="bukaModalEdit('${layerType}', ${id}, ${JSON.stringify(properties).replace(/"/g, '&quot;')})" class="btn btn-sm text-dark w-50 fw-bold border-2 border-dark rounded-3 shadow-sm" style="background-color: #e9c46a;">✏️ Edit</button>
                    <button onclick="hapusData('${layerType}', ${id})" class="btn btn-sm text-white w-50 fw-bold border-2 border-dark rounded-3 shadow-sm" style="background-color: #e76f51;">🗑️ Hapus</button>
                </div>
            </div>`;
            return konten;
        }

        // 9. Buka Modal untuk Edit
        window.bukaModalEdit = function(tipe, id, data) {
            aksiSekarang = 'edit';
            idDataDiedit = id;
            tipeGeom = tipe;

            const brandText = document.getElementById('brand-text');
            if (brandText) brandText.innerText = '🌱 Edit Data';

            let dataLama = {
                jenis: tipe,
                nama: data.nama || '',
                komoditas: data.komoditas || data.jenis_pasar || '',
                harga: data.harga_beli || data.harga_jual || '',
                kecamatan: data.kecamatan || '',
                luas_ha: data.luas_ha || '',
                kondisi: data.kondisi || '',
                panjang_km: data.panjang_km || '',
                foto: data.foto || ''
            };
            tampilkanModal(tipe, dataLama);
            map.closePopup();
        };

        // 10. Helper Load Data ke Peta dengan Kalkulator Statistik
        function muatLayer(url, layerGroup, styleOptions, tipeLayer) {
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    layerGroup.clearLayers();

                    // --- LOGIKA HITUNG STATISTIK DINAMIS ---
                    const jumlahFitur = data.features ? data.features.length : 0;

                    if (tipeLayer === 'pengepul') {
                        document.getElementById('stat-pengepul').innerText = jumlahFitur;
                    } else if (tipeLayer === 'pasar') {
                        document.getElementById('stat-pasar').innerText = jumlahFitur;
                    } else if (tipeLayer === 'lahan') {
                        document.getElementById('stat-lahan').innerText = jumlahFitur;
                    } else if (tipeLayer === 'jalan') {
                        let totalPanjang = 0;
                        if (data.features) {
                            data.features.forEach(f => {
                                totalPanjang += parseFloat(f.properties.panjang_km || 0);
                            });
                        }
                        document.getElementById('stat-jalan').innerText = totalPanjang.toFixed(1);
                    }
                    // ---------------------------------------

                    L.geoJSON(data, {
                        style: styleOptions,
                        onEachFeature: function(feature, layer) {
                            layer.bindPopup(formatPopup(feature.properties, tipeLayer, feature.properties
                                .id));
                        }
                    }).addTo(layerGroup);
                })
                .catch(err => console.error('Gagal memuat layer:', err));
        }

        function muatSemuaLayer() {
            muatLayer('/api/geojson/pengepul', layerPengepul, {}, 'pengepul');
            muatLayer('/api/geojson/pasar', layerPasar, {}, 'pasar');
            muatLayer('/api/geojson/lahan', layerLahan, {
                color: '#2a9d8f',
                fillOpacity: 0.4,
                weight: 2
            }, 'lahan');
            muatLayer('/api/geojson/jalan', layerJalan, {
                color: '#e76f51',
                weight: 4
            }, 'jalan');

            layerPengepul.addTo(map);
            layerPasar.addTo(map);
            layerLahan.addTo(map);
            layerJalan.addTo(map);
        }

        // 11. Hapus Data
        window.hapusData = function(tabel, id) {
            if (!window.confirm('🗑️ Yakin ingin menghapus data ini dari peta?')) return;

            fetch(`/${tabel}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    }
                })
                .then(res => {
                    if (!res.ok) throw new Error();
                    tampilkanNotif('🗑️ Data berhasil dihapus dari sistem.', 'danger');
                    muatSemuaLayer();
                })
                .catch(() => tampilkanNotif('❌ Gagal menghapus data.', 'danger'));
        };

        // Muat layer pertama kali
        muatSemuaLayer();

        // =========================================================================
        // UTILITY FUNCTIONS (Live Preview & Custom Pop-up Toast)
        // =========================================================================

        window.bacaPreviewFoto = function(input) {
            const container = document.getElementById('previewFotoContainer');
            const img = document.getElementById('imgPreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    container.classList.remove('d-none');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function tampilkanNotif(pesan, tipe = 'success') {
            let container = document.getElementById('custom-toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'custom-toast-container';
                container.style.cssText = 'position: fixed; top: 80px; right: 20px; z-index: 9999; pointer-events: none;';
                document.body.appendChild(container);
            }

            const warnaBg = tipe === 'success' ? '#2a9d8f' : '#e76f51';
            const toast = document.createElement('div');
            toast.style.cssText = `
                background-color: ${warnaBg};
                color: white;
                font-weight: bold;
                padding: 12px 20px;
                margin-bottom: 10px;
                border: 3px solid #1a1a1a;
                border-radius: 8px;
                box-shadow: 4px 4px 0px #1a1a1a;
                min-width: 280px;
                transition: all 0.4s ease;
                pointer-events: auto;
            `;
            toast.innerHTML = pesan;
            container.appendChild(toast);

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(50px)';
                setTimeout(() => toast.remove(), 400);
            }, 3500);
        }
    </script>
@endpush
