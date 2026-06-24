<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengepul;
use App\Models\Pasar;
use App\Models\Lahan;
use App\Models\Jalan;
use Illuminate\Support\Facades\DB;

class GeoJsonController extends Controller
{
    public function pengepul()
    {
        $data = DB::table('pengepul')
            ->selectRaw("id, nama, komoditas, harga_beli, foto, kecamatan,
                ST_AsGeoJSON(geom) as geom")
            ->whereNotNull('geom')
            ->get();

        return $this->toFeatureCollection($data, ['nama', 'komoditas', 'harga_beli', 'foto', 'kecamatan']);
    }

    public function pasar()
    {
        $data = DB::table('pasar')
            ->selectRaw("id, nama, jenis_pasar, harga_jual, foto, kecamatan,
                ST_AsGeoJSON(geom) as geom")
            ->whereNotNull('geom')
            ->get();

        return $this->toFeatureCollection($data, ['nama', 'jenis_pasar', 'harga_jual', 'foto', 'kecamatan']);
    }

    public function lahan()
    {
        $data = DB::table('lahan')
            ->selectRaw("id, komoditas, luas_ha, kecamatan,
                ST_AsGeoJSON(geom) as geom")
            ->whereNotNull('geom')
            ->get();

        return $this->toFeatureCollection($data, ['komoditas', 'luas_ha', 'kecamatan']);
    }

    public function jalan()
    {
        $data = DB::table('jalan')
            ->selectRaw("id, kondisi, panjang_km, kecamatan,
                ST_AsGeoJSON(geom) as geom")
            ->whereNotNull('geom')
            ->get();

        return $this->toFeatureCollection($data, ['kondisi', 'panjang_km', 'kecamatan']);
    }

    private function toFeatureCollection($data, array $props)
    {
        $features = $data->map(function ($item) use ($props) {
            $properties = ['id' => $item->id];
            foreach ($props as $p) {
                $properties[$p] = $item->$p ?? null;
            }
            return [
                'type'       => 'Feature',
                'geometry'   => json_decode($item->geom),
                'properties' => $properties,
            ];
        });

        return response()->json([
            'type'     => 'FeatureCollection',
            'features' => $features,
        ]);
    }
}
