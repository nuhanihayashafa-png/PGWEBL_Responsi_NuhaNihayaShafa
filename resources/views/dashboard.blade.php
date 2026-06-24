<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard AgroTrace
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Kartu Ringkasan --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-orange-200 rounded-xl p-5 text-center shadow">
                    <div class="text-4xl font-extrabold">{{ $total_lahan }}</div>
                    <div class="text-sm font-semibold mt-1 uppercase opacity-70">🌱 Total Lahan</div>
                </div>
                <div class="bg-yellow-200 rounded-xl p-5 text-center shadow">
                    <div class="text-4xl font-extrabold">{{ $total_pengepul }}</div>
                    <div class="text-sm font-semibold mt-1 uppercase opacity-70">🏢 Pos Pengepul</div>
                </div>
                <div class="bg-cyan-200 rounded-xl p-5 text-center shadow">
                    <div class="text-4xl font-extrabold">{{ $total_pasar }}</div>
                    <div class="text-sm font-semibold mt-1 uppercase opacity-70">🏪 Pasar Aktif</div>
                </div>
                <div class="bg-red-300 rounded-xl p-5 text-center shadow">
                    <div class="text-4xl font-extrabold">{{ $total_jalan }}</div>
                    <div class="text-sm font-semibold mt-1 uppercase opacity-70">🛣️ Jalur Jalan</div>
                </div>
            </div>

            {{-- Grafik --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-gray-700 mb-4">Sebaran Data per Kategori</h3>
                <canvas id="chartKomoditas" height="80"></canvas>
            </div>

            {{-- Data Terbaru --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-gray-700 mb-4">5 Pengepul Terbaru</h3>
                <table class="w-full text-sm text-left">
                    <thead class="bg-green-100 text-green-800">
                        <tr>
                            <th class="py-2 px-3">Nama</th>
                            <th class="py-2 px-3">Komoditas</th>
                            <th class="py-2 px-3">Kecamatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data_terbaru as $d)
                            <tr class="border-b">
                                <td class="py-2 px-3 font-medium">{{ $d->nama }}</td>
                                <td class="py-2 px-3">{{ $d->komoditas }}</td>
                                <td class="py-2 px-3">{{ $d->kecamatan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-3 text-center text-gray-400">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- Script chart diletakkan di sini, di dalam layout --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('chartKomoditas'), {
            type: 'bar',
            data: {
                labels: ['Lahan', 'Pengepul', 'Pasar', 'Jalan'],
                datasets: [{
                    label: 'Jumlah Data',
                    data: [{{ $total_lahan }}, {{ $total_pengepul }}, {{ $total_pasar }},
                        {{ $total_jalan }}
                    ],
                    backgroundColor: ['#f4a261', '#e9c46a', '#a8dadc', '#e76f51'],
                    borderRadius: 6
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>
