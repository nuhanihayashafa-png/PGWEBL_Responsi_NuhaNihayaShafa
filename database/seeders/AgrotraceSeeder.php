<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgrotraceSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Pengepul (Titik / Point)
        DB::table('pengepul')->insert([
            [
                'nama' => 'Pengepul Kopi Arabika Bowongso',
                'komoditas' => 'Kopi Arabika',
                'harga_beli' => 95000,
                'kecamatan' => 'Kalikajar',
                'geom' => DB::raw("ST_GeomFromGeoJSON('{\"type\":\"Point\",\"coordinates\":[109.9924,-7.3712]}')"),
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nama' => 'Gudang Sayur Makmur Dieng',
                'komoditas' => 'Kentang & Kubis',
                'harga_beli' => 12000,
                'kecamatan' => 'Kejajar',
                'geom' => DB::raw("ST_GeomFromGeoJSON('{\"type\":\"Point\",\"coordinates\":[109.9185,-7.2340]}')"),
                'created_at' => now(), 'updated_at' => now()
            ]
        ]);

        // 2. Data Pasar (Titik / Point)
        DB::table('pasar')->insert([
            [
                'nama' => 'Pasar Induk Wonosobo',
                'jenis_pasar' => 'Pusat Distribusi Daerah',
                'harga_jual' => 15000,
                'kecamatan' => 'Wonosobo',
                'geom' => DB::raw("ST_GeomFromGeoJSON('{\"type\":\"Point\",\"coordinates\":[109.9015,-7.3562]}')"),
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nama' => 'Pasar Kertek',
                'jenis_pasar' => 'Pasar Tradisional Sayur',
                'harga_jual' => 14500,
                'kecamatan' => 'Kertek',
                'geom' => DB::raw("ST_GeomFromGeoJSON('{\"type\":\"Point\",\"coordinates\":[109.9482,-7.3695]}')"),
                'created_at' => now(), 'updated_at' => now()
            ]
        ]);

        // 3. Data Lahan Pertanian (Area / Polygon)
        DB::table('lahan')->insert([
            [
                'komoditas' => 'Teh Tambi',
                'luas_ha' => 25.5,
                'kecamatan' => 'Garung',
                'geom' => DB::raw("ST_GeomFromGeoJSON('{\"type\":\"Polygon\",\"coordinates\":[[[109.9320,-7.2750],[109.9380,-7.2750],[109.9380,-7.2810],[109.9320,-7.2810],[109.9320,-7.2750]]]}')"),
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'komoditas' => 'Carica Dieng',
                'luas_ha' => 8.2,
                'kecamatan' => 'Kejajar',
                'geom' => DB::raw("ST_GeomFromGeoJSON('{\"type\":\"Polygon\",\"coordinates\":[[[109.9150,-7.2210],[109.9200,-7.2210],[109.9200,-7.2260],[109.9150,-7.2260],[109.9150,-7.2210]]]}')"),
                'created_at' => now(), 'updated_at' => now()
            ]
        ]);

        // 4. Data Jalan Akses (Garis / Polyline)
        DB::table('jalan')->insert([
            [
                'kondisi' => 'Baik',
                'panjang_km' => 15.3,
                'kecamatan' => 'Kejajar - Garung',
                'geom' => DB::raw("ST_GeomFromGeoJSON('{\"type\":\"LineString\",\"coordinates\":[[109.9015,-7.3562],[109.9150,-7.3000],[109.9185,-7.2340]]}')"),
                'created_at' => now(), 'updated_at' => now()
            ]
        ]);
    }
}
