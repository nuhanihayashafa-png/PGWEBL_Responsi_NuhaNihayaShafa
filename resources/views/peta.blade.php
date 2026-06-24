@extends('layouts.app')

@section('content')
    <!-- Info Panel (Top Right) - Tanggal, Waktu, User, Total Stats -->
    <div class="position-absolute roblox-box p-3"
        style="top: 90px; right: 20px; z-index: 1000; width: 300px; background: rgba(255, 255, 255, 0.98);">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
                <p class="text-muted mb-1" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px;">Waktu Realtime</p>
                <h6 id="current-time" class="fw-bold text-dark" style="font-family: 'Courier New', monospace; font-size: 14px;">--:--:--</h6>
                <p id="current-date" class="text-muted mb-0" style="font-size: 11px;">--</p>
            </div>
        </div>
        <hr class="border-light my-2" style="opacity: 0.3;">

        <div class="mb-2">
            <p class="text-muted mb-1" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px;">User Aktif</p>
            <p class="text-dark fw-bold mb-0" style="font-size: 12px;">{{ Auth::user()->name ?? 'Guest' }}</p>
        </div>
        <hr class="border-light my-2" style="opacity: 0.3;">

        <p class="text-muted mb-2" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px;">Total Data</p>
        <div class="row g-2 text-center text-dark" style="font-size: 11px;">
            <div class="col-6">
                <div class="p-2 roblox-box" style="background: #FFD93D; color: #1a1a1a;">
                    <span class="d-block fw-bold small">Lahan</span>
                    <span id="total-stat-lahan" class="fw-800">0</span>
                </div>
            </div>
            <div class="col-6">
                <div class="p-2 roblox-box" style="background: #6BCB77; color: white;">
                    <span class="d-block fw-bold small">Pengepul</span>
                    <span id="total-stat-pengepul" class="fw-800">0</span>
                </div>
            </div>
            <div class="col-6">
                <div class="p-2 roblox-box" style="background: #FF6B9D; color: white;">
                    <span class="d-block fw-bold small">Pasar</span>
                    <span id="total-stat-pasar" class="fw-800">0</span>
                </div>
            </div>
            <div class="col-6">
                <div class="p-2 roblox-box" style="background: #00A4EF; color: white;">
                    <span class="d-block fw-bold small">Jalan</span>
                    <span id="total-stat-jalan" class="fw-800">0</span> km
                </div>
            </div>
        </div>
    </div>

    <!-- Monitoring Panel (Bottom Left) -->
    <div class="position-absolute roblox-box p-3"
        style="bottom: 20px; left: 20px; z-index: 1000; width: 320px; background: rgba(255, 255, 255, 0.98);">
        <h6 class="fw-800 text-dark mb-1">AGROTRACE MONITORING</h6>
        <p class="text-muted mb-3" style="font-size: 11px; line-height: 1.4;">
            Sistem Geospasial Pelacakan Distribusi Logistik & Rantai Pasok Pertanian Wonosobo.
        </p>
        <hr class="border-light my-2" style="opacity: 0.3;">

        <div class="row g-2 text-center text-dark" style="font-size: 12px;">
            <div class="col-6">
                <div class="p-2 roblox-box" style="background: #FFD93D; color: #1a1a1a;">
                    <span class="d-block fw-bold">Lahan</span>
                    <span id="stat-lahan" class="fw-800 fs-6">0</span> <span class="text-muted small">Unit</span>
                </div>
            </div>
            <div class="col-6">
                <div class="p-2 roblox-box" style="background: #6BCB77; color: white;">
                    <span class="d-block fw-bold">Pengepul</span>
                    <span id="stat-pengepul" class="fw-800 fs-6">0</span> <span class="text-muted small">Titik</span>
                </div>
            </div>
            <div class="col-6">
                <div class="p-2 roblox-box" style="background: #FF6B9D; color: white;">
                    <span class="d-block fw-bold">Pasar</span>
                    <span id="stat-pasar" class="fw-800 fs-6">0</span> <span class="text-muted small">Titik</span>
                </div>
            </div>
            <div class="col-6">
                <div class="p-2 roblox-box" style="background: #00A4EF; color: white;">
                    <span class="d-block fw-bold">Jalan</span>
                    <span id="stat-jalan" class="fw-800 fs-6">0</span> <span class="text-muted small">Km</span>
                </div>
            </div>
        </div>
    </div>

    <div id="map" style="height: calc(100vh - 76px); z-index: 1; border-top: 3px solid #00A4EF;"></div>

    <div class="modal fade" id="modalTambah" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content roblox-box">
                <div class="modal-header" style="background: linear-gradient(90deg, #00A4EF 0%, #0088CC 100%); border: none;">
                    <h5 class="modal-title fw-bolder text-white" id="judulModal" style="letter-spacing: 0.5px; text-transform: uppercase;">Tambah Data</h5>
                    <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" style="opacity: 1;"></button>
                </div>
                <div class="modal-body" id="isiModal">
                </div>
                <div class="modal-footer border-top border-light" style="background-color: #f0f2f5; gap: 12px;">
                    <button type="button" id="btnAdjustPosition" class="btn roblox-btn d-none" style="background: linear-gradient(135deg, #00A4EF 0%, #0088CC 100%); color: white !important; text-transform: uppercase; font-weight: bold; border: none;">Adjust Position</button>
                    <button type="button" class="btn roblox-btn roblox-btn-accent"
                        data-bs-dismiss="modal" style="background: linear-gradient(135deg, #FF6B9D 0%, #C44569 100%) !important;">Cancel</button>
                    <button type="button" class="btn roblox-btn roblox-btn-primary" id="btnSimpan">Save</button>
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
            'Pengepul': layerPengepul,
            'Pasar': layerPasar,
            'Lahan Pertanian': layerLahan,
            'Jalan Akses': layerJalan,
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
        window.allLayers = {}; // Untuk menyimpan referensi object layer asli peta
        let idTombolKontrol = null;
        let layerBeingEdited = null; // Layer yang sedang diedit untuk geometry adjustment

        // ===== REALTIME CLOCK & SYNC STATS =====
        function updateRealtimeClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('current-time').innerText = `${hours}:${minutes}:${seconds}`;

            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateStr = now.toLocaleDateString('id-ID', options);
            document.getElementById('current-date').innerText = dateStr;
        }

        function syncTotalStats() {
            const lahan = document.getElementById('stat-lahan')?.innerText || '0';
            const pengepul = document.getElementById('stat-pengepul')?.innerText || '0';
            const pasar = document.getElementById('stat-pasar')?.innerText || '0';
            const jalan = document.getElementById('stat-jalan')?.innerText || '0';

            document.getElementById('total-stat-lahan').innerText = lahan;
            document.getElementById('total-stat-pengepul').innerText = pengepul;
            document.getElementById('total-stat-pasar').innerText = pasar;
            document.getElementById('total-stat-jalan').innerText = jalan;
        }

        // Update clock setiap detik
        updateRealtimeClock();
        setInterval(updateRealtimeClock, 1000);

        // Update stats setiap 2 detik (sinkronisasi dengan monitoring panel)
        syncTotalStats();
        setInterval(syncTotalStats, 2000);
        // ======================================

        // Reset state jika modal ditutup
        document.getElementById('modalTambah').addEventListener('hidden.bs.modal', function() {
            aksiSekarang = 'tambah';
            idDataDiedit = null;
            geomTersimpan = null;
            layerBeingEdited = null;
            drawnItems.clearLayers();
            document.getElementById('btnAdjustPosition').classList.add('d-none');
            muatSemuaLayer();
        });

        // 4a. Handle "Adjust Position" button - untuk edit geometry
        document.getElementById('btnAdjustPosition').addEventListener('click', function() {
            if (!layerBeingEdited) {
                tampilkanNotif('Layer tidak ditemukan untuk diedit.', 'danger');
                return;
            }

            // Sembunyikan modal sementara
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalTambah'));
            if (modal) modal.hide();

            tampilkanNotif('Mode Ubah Geometri - Sesuaikan posisi/vertex lalu klik "Selesai".', 'info');

            // Bersihkan gambar sementara terdahulu
            drawnItems.clearLayers();

            let layerEdit;
            try {
                if (tipeGeom === 'lahan') {
                    layerEdit = L.polygon(layerBeingEdited.getLatLngs(), { color: '#FFD93D', weight: 4 });
                    layerEdit.editing.enable();
                } else if (tipeGeom === 'jalan') {
                    layerEdit = L.polyline(layerBeingEdited.getLatLngs(), { color: '#e76f51', weight: 5 });
                    layerEdit.editing.enable();
                } else {
                    // Untuk marker/pengepul/pasar
                    const latlng = layerBeingEdited.getLatLng ? layerBeingEdited.getLatLng() : layerBeingEdited.getLatLngs()[0];
                    layerEdit = L.marker(latlng, { draggable: true });
                    layerEdit.dragging.enable();
                    layerEdit.on('dragend', function() {
                        const newLatLng = layerEdit.getLatLng();
                        geomTersimpan = JSON.stringify({ type: 'Point', coordinates: [newLatLng.lng, newLatLng.lat] });
                    });
                }

                drawnItems.addLayer(layerEdit);
                layerBeingEdited.remove();

                tampilkanTombolKontrolGeometri(function() {
                    try {
                        const geojson = layerEdit.toGeoJSON();
                        if (!geojson || !geojson.geometry) {
                            tampilkanNotif('Error mengekstrak geometri. Silakan coba lagi.', 'danger');
                            return;
                        }
                        geomTersimpan = JSON.stringify(geojson.geometry);

                        if (idTombolKontrol) idTombolKontrol.remove();
                        drawnItems.clearLayers();

                        // Update coordinate display di modal
                        updateModalCoordinates(geojson.geometry);

                        tampilkanNotif('Geometri berhasil diperbarui. Klik Save untuk menyimpan.', 'success');

                        // Tampilkan modal kembali
                        const newModal = new bootstrap.Modal(document.getElementById('modalTambah'));
                        newModal.show();
                    } catch (e) {
                        console.error('Error in geometry finalize:', e);
                        tampilkanNotif('Terjadi kesalahan saat memproses geometri.', 'danger');
                    }
                }, function() {
                    if (idTombolKontrol) idTombolKontrol.remove();
                    drawnItems.clearLayers();
                    tampilkanNotif('Perubahan geometri dibatalkan.', 'warning');

                    // Tampilkan modal kembali
                    const newModal = new bootstrap.Modal(document.getElementById('modalTambah'));
                    newModal.show();

                    // Muat ulang layer
                    muatSemuaLayer();
                });
            } catch (e) {
                console.error('Error adjusting geometry:', e);
                tampilkanNotif('Error menyesuaikan posisi: ' + e.message, 'danger');

                // Tampilkan modal kembali
                const newModal = new bootstrap.Modal(document.getElementById('modalTambah'));
                newModal.show();
                muatSemuaLayer();
            }
        });

        // 5. Tangkap event gambar di peta
        map.on(L.Draw.Event.CREATED, function(e) {
            drawnItems.clearLayers();
            drawnItems.addLayer(e.layer);

            const geojson = e.layer.toGeoJSON();
            geomTersimpan = JSON.stringify(geojson.geometry);
            tipeGeom = e.layerType;

            tampilkanModal(tipeGeom, null, geojson.geometry);
        });

        // 6. Fungsi Form Modal Dinamis
        function formatGeomCoordinates(geom) {
            if (!geom) return '';
            if (geom.type === 'Point') {
                return `${geom.coordinates[1]}, ${geom.coordinates[0]}`;
            }
            if (geom.type === 'LineString') {
                return geom.coordinates.map(c => `${c[1]}, ${c[0]}`).join('\n');
            }
            if (geom.type === 'Polygon') {
                return geom.coordinates[0].map(c => `${c[1]}, ${c[0]}`).join('\n');
            }
            return JSON.stringify(geom.coordinates);
        }

        function parsePointCoords(geom) {
            if (!geom || geom.type !== 'Point') return { lat: '', lng: '' };
            return { lat: geom.coordinates[1], lng: geom.coordinates[0] };
        }

        function updateModalCoordinates(geom) {
            // Update coordinate display jika modal terbuka
            const coordField = document.getElementById('fKoordinat');
            const latField = document.getElementById('fLatitude');
            const lngField = document.getElementById('fLongitude');

            if (coordField) {
                coordField.value = formatGeomCoordinates(geom);
            }
            if (latField) {
                const coords = parsePointCoords(geom);
                latField.value = coords.lat;
            }
            if (lngField) {
                const coords = parsePointCoords(geom);
                lngField.value = coords.lng;
            }
        }

        function tampilkanModal(tipe, dataLama = null, geomData = null) {
            let geom = null;
            try {
                geom = geomData || (geomTersimpan ? JSON.parse(geomTersimpan) : null);
            } catch (e) {
                console.error('JSON parse error:', e);
                geom = null;
            }
            const coordText = formatGeomCoordinates(geom);
            const pointCoords = parsePointCoords(geom);

            let judul = (aksiSekarang === 'edit') ? 'Edit Data' : 'Tambah Data';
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
                    <div class="row g-2 mb-3">
                        <div class="col">
                            <label class="form-label fw-bold text-dark small">Latitude</label>
                            <input type="text" class="form-control border-2 border-dark shadow-sm" id="fLatitude" placeholder="Latitude" value="${pointCoords.lat}" readonly>
                        </div>
                        <div class="col">
                            <label class="form-label fw-bold text-dark small">Longitude</label>
                            <input type="text" class="form-control border-2 border-dark shadow-sm" id="fLongitude" placeholder="Longitude" value="${pointCoords.lng}" readonly>
                        </div>
                    </div>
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
                    <label class="form-label fw-bold text-dark small">Koordinat Geometri</label>
                    <textarea class="form-control mb-3 border-2 border-dark shadow-sm" id="fKoordinat" rows="4" readonly>${coordText}</textarea>
                    <div class="small text-muted mb-3">Koordinat ditampilkan dalam format Lat, Lng; perbarui geometri di peta lalu klik "Selesai Ubah Geometri".</div>
                    <input type="text" class="form-control mb-3 border-2 border-dark shadow-sm" id="fKomoditas" placeholder="Komoditas Utama (ex: Kentang)..." value="${dataLama ? dataLama.komoditas : ''}" required>
                    <input type="number" class="form-control mb-3 border-2 border-dark shadow-sm" step="0.1" id="fLuas" placeholder="Luas Area (Hektar)..." value="${dataLama ? dataLama.luas_ha : ''}" required>
                    <input type="text" class="form-control mb-3 border-2 border-dark shadow-sm" id="fKecamatan" placeholder="Kecamatan..." value="${dataLama ? dataLama.kecamatan : ''}">
                `;
            } else if (tipe === 'polyline' || tipe === 'jalan') {
                judul += ' Jalur Akses';
                isi = `
                    <label class="form-label fw-bold text-dark small">Koordinat Geometri</label>
                    <textarea class="form-control mb-3 border-2 border-dark shadow-sm" id="fKoordinat" rows="4" readonly>${coordText}</textarea>
                    <div class="small text-muted mb-3">Koordinat ditampilkan dalam format Lat, Lng; perbarui geometri di peta lalu klik "Selesai Ubah Geometri".</div>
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

            try {
                // Safe access to form fields (they may not exist depending on modal content)
                if (tipeGeom === 'marker' || tipeGeom === 'pengepul' || tipeGeom === 'pasar') {
                    const jenisEl = document.getElementById('jenisData');
                    const jenis = jenisEl ? jenisEl.value : tipeGeom;
                    jenisTarget = jenis;
                    url = `/${jenis}`;

                    const fNama = document.getElementById('fNama');
                    const fKecamatan = document.getElementById('fKecamatan');
                    if (fNama) formData.append('nama', fNama.value);
                    if (fKecamatan) formData.append('kecamatan', fKecamatan.value);

                    const fKomoditas = document.getElementById('fKomoditas');
                    const fHarga = document.getElementById('fHarga');
                    if (jenis === 'pasar') {
                        if (fKomoditas) formData.append('jenis_pasar', fKomoditas.value);
                        if (fHarga) formData.append('harga_jual', fHarga.value || 0);
                    } else {
                        if (fKomoditas) formData.append('komoditas', fKomoditas.value);
                        if (fHarga) formData.append('harga_beli', fHarga.value || 0);
                    }

                    const foto = document.getElementById('fFoto');
                    if (foto && foto.files && foto.files[0]) formData.append('foto', foto.files[0]);

                } else if (tipeGeom === 'polygon' || tipeGeom === 'lahan') {
                    url = '/lahan';
                    jenisTarget = 'lahan';
                    const fKomoditas = document.getElementById('fKomoditas');
                    const fLuas = document.getElementById('fLuas');
                    const fKecamatan = document.getElementById('fKecamatan');
                    if (fKomoditas) formData.append('komoditas', fKomoditas.value);
                    if (fLuas) formData.append('luas_ha', fLuas.value || 0);
                    if (fKecamatan) formData.append('kecamatan', fKecamatan.value);

                } else if (tipeGeom === 'polyline' || tipeGeom === 'jalan') {
                    url = '/jalan';
                    jenisTarget = 'jalan';
                    const fKondisi = document.getElementById('fKondisi');
                    const fPanjang = document.getElementById('fPanjang');
                    const fKecamatan = document.getElementById('fKecamatan');
                    if (fKondisi) formData.append('kondisi', fKondisi.value);
                    if (fPanjang) formData.append('panjang_km', fPanjang.value || 0);
                    if (fKecamatan) formData.append('kecamatan', fKecamatan.value);
                }

                if (aksiSekarang === 'edit') {
                    if (!url) throw new Error('Target URL tidak ditentukan.');
                    url = `${url}/${idDataDiedit}`;
                    formData.append('_method', 'PUT');
                }

                if (!url) {
                    tampilkanNotif('Tidak bisa menyimpan: tujuan tidak diketahui.', 'danger');
                    return;
                }

                const btn = document.getElementById('btnSimpan');
                if (btn) {
                    btn.innerHTML = 'Saving...';
                    btn.disabled = true;
                }

                fetch(url, {
                        method: 'POST',
                        body: formData
                    })
                    .then(async res => {
                        const data = await res.json().catch(() => ({}));
                        if (!res.ok || data.status !== 'ok') throw data;
                        return data;
                    })
                    .then(data => {
                        const modalEl = document.getElementById('modalTambah');
                        if (modalEl && bootstrap.Modal.getInstance(modalEl)) bootstrap.Modal.getInstance(modalEl).hide();

                        const message = data.message || (aksiSekarang === 'edit' ? 'Data berhasil diperbarui!' : 'Data baru berhasil ditambahkan!');
                        tampilkanNotif(message, 'success');
                        muatSemuaLayer();
                    })
                    .catch(err => {
                        const message = err && err.message ? err.message : 'Gagal memproses data. Periksa kembali formulir Anda.';
                        tampilkanNotif(`ERROR: ${message}`.replace('ERROR: ERROR:', 'ERROR:'), 'danger');
                    })
                    .finally(() => {
                        if (btn) {
                            btn.innerHTML = 'Save';
                            btn.disabled = false;
                        }
                    });

            } catch (e) {
                console.error('Error preparing form data:', e);
                tampilkanNotif('Terjadi kesalahan saat menyiapkan data. Periksa form Anda.', 'danger');
            }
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
                <div class="d-flex gap-2 mt-3 pt-3 border-top border-light">
                    <button onclick="bukaModalEdit('${layerType}', ${id}, ${JSON.stringify(properties).replace(/"/g, '&quot;')})" class="btn btn-sm text-white w-50 fw-bold rounded-2 shadow-sm" style="background: linear-gradient(135deg, #FFD93D 0%, #FFC300 100%); color: #1a1a1a !important;">Edit</button>
                    <button onclick="hapusData('${layerType}', ${id})" class="btn btn-sm text-white w-50 fw-bold rounded-2 shadow-sm" style="background: linear-gradient(135deg, #FF6B9D 0%, #C44569 100%);">Delete</button>
                </div>
            </div>`;
            return konten;
        }

        // 9. Buka Modal untuk Edit (Form terlebih dahulu, geometry opsional)
        window.bukaModalEdit = function(tipe, id, data) {
            try {
                map.closePopup();
            } catch (e) {
                console.error('Error closing popup:', e);
            }

            const key = `${tipe}_${id}`;
            const layerAsli = window.allLayers[key];
            if (!layerAsli || !layerAsli.toGeoJSON) {
                tampilkanNotif('Data tidak tersedia untuk diedit.', 'danger');
                return;
            }

            aksiSekarang = 'edit';
            idDataDiedit = id;
            tipeGeom = tipe;
            layerBeingEdited = layerAsli;

            try {
                const geojson = layerAsli.toGeoJSON();
                if (!geojson || !geojson.geometry) throw new Error('Invalid geometry');
                geomTersimpan = JSON.stringify(geojson.geometry);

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
                tampilkanModal(tipe, dataLama, geojson.geometry);

                // Tampilkan tombol "Adjust Position" untuk edit mode
                document.getElementById('btnAdjustPosition').classList.remove('d-none');
            } catch (e) {
                console.error('Error retrieving layer geometry:', e);
                tampilkanNotif('Error mengakses data layer.', 'danger');
            }
        };

        // 10. Helper Load Data ke Peta dengan Kalkulator Statistik
        function muatLayer(url, layerGroup, styleOptions, tipeLayer) {
            fetch(url)
                .then(res => {
                    if (!res.ok) throw new Error(`HTTP ${res.status}`);
                    return res.json();
                })
                .then(data => {
                    if (!data || !data.features) throw new Error('Invalid GeoJSON data');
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
                            try {
                                if (!feature.properties || !feature.properties.id) {
                                    console.warn('Missing feature properties or id');
                                    return;
                                }
                                const key = `${tipeLayer}_${feature.properties.id}`;
                                window.allLayers[key] = layer;
                                layer.bindPopup(formatPopup(feature.properties, tipeLayer, feature.properties.id));
                            } catch (e) {
                                console.error('Error in onEachFeature:', e);
                            }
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
                .then(async res => {
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok || data.status !== 'ok') throw data;
                    return data;
                })
                .then(data => {
                    tampilkanNotif(data.message || 'Data berhasil dihapus dari sistem.', 'success');
                    muatSemuaLayer();
                })
                .catch(err => {
                    const message = err && err.message ? err.message : 'Gagal menghapus data.';
                    tampilkanNotif(`ERROR: ${message}`.replace('ERROR: ERROR:', 'ERROR:'), 'danger');
                });
        };

        // Muat layer pertama kali
        muatSemuaLayer();

        // =========================================================================
        // UTILITY FUNCTIONS (Live Preview & Custom Pop-up Toast)
        // =========================================================================

        window.bacaPreviewFoto = function(input) {
            const container = document.getElementById('previewFotoContainer');
            const img = document.getElementById('imgPreview');

            if (!container || !img) return;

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
                container.style.cssText = 'position: fixed; top: 100px; right: 20px; z-index: 9999; pointer-events: none;';
                document.body.appendChild(container);
            }

            const warnaBg = tipe === 'success' ? '#6BCB77' : '#FF6B9D';
            const toast = document.createElement('div');
            toast.style.cssText = `
                background: ${tipe === 'success' ? 'linear-gradient(135deg, #6BCB77 0%, #4D996D 100%)' : 'linear-gradient(135deg, #FF6B9D 0%, #C44569 100%)'};
                color: white;
                font-weight: 700;
                padding: 14px 20px;
                margin-bottom: 12px;
                border-radius: 8px;
                box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
                min-width: 280px;
                transition: all 0.4s ease;
                pointer-events: auto;
                font-size: 0.95rem;
            `;
            toast.innerHTML = pesan;
            container.appendChild(toast);

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(50px)';
                setTimeout(() => toast.remove(), 400);
            }, 3500);
        }

        // =========================================================================
        // MAP CONTROLS & LEGEND
        // =========================================================================
        const legend = L.control({
            position: 'bottomright'
        });

        legend.onAdd = function() {
            const div = L.DomUtil.create('div', 'leaflet-legend');
            div.innerHTML = `
                <div style="background: #ffffff; padding: 14px 16px; border-radius: 8px; box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15); font-family: 'Segoe UI', sans-serif; font-size: 12px; color: #1a1a1a;">
                    <b class="d-block mb-2" style="font-size: 13px; letter-spacing: 0.5px; text-transform: uppercase;">Legend</b>
                    <div class="mb-1"><span style="display: inline-block; width: 12px; height: 12px; background: #FFD93D; border-radius: 2px; margin-right: 6px;"></span> <b>Lahan:</b> Area Pertanian</div>
                    <div class="mb-1"><span style="display: inline-block; width: 12px; height: 12px; background: #6BCB77; border-radius: 50%; margin-right: 6px;"></span> <b>Pengepul:</b> Titik Penjemputan</div>
                    <div class="mb-1"><span style="display: inline-block; width: 12px; height: 12px; background: #FF6B9D; border-radius: 50%; margin-right: 6px;"></span> <b>Pasar:</b> Titik Pasar Tani</div>
                    <div><span style="display: inline-block; width: 12px; height: 3px; background: #00A4EF; border-radius: 1px; margin-right: 6px;"></span> <b>Jalan:</b> Jalur Akses</div>
                </div>`;
            return div;
        };

        legend.addTo(map);

        function tampilkanTombolKontrolGeometri(onSimpan, onBatal) {
            if (idTombolKontrol) idTombolKontrol.remove();

            idTombolKontrol = document.createElement('div');
            idTombolKontrol.style.cssText = 'position: fixed; top: 100px; left: 50%; transform: translateX(-50%); z-index: 2000; background: white; padding: 12px 20px; border-radius: 8px; box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15); display: flex; gap: 12px; align-items: center;';
            idTombolKontrol.innerHTML = `
                <span class="fw-bold small text-dark" style="font-family: 'Segoe UI', sans-serif; text-transform: uppercase; letter-spacing: 0.3px;">Drag vertices untuk ubah geometri</span>
                <button id="btnSelesaiGeom" class="btn btn-sm fw-bold rounded-2 px-3" style="background: linear-gradient(135deg, #6BCB77 0%, #4D996D 100%); color: white; text-transform: uppercase; border: none;">Selesai</button>
                <button id="btnBatalGeom" class="btn btn-sm fw-bold rounded-2 px-3" style="background: linear-gradient(135deg, #FF6B9D 0%, #C44569 100%); color: white; text-transform: uppercase; border: none;">Batal</button>
            `;
            document.body.appendChild(idTombolKontrol);

            document.getElementById('btnSelesaiGeom').addEventListener('click', onSimpan);
            document.getElementById('btnBatalGeom').addEventListener('click', onBatal);
        }
    </script>
@endpush
