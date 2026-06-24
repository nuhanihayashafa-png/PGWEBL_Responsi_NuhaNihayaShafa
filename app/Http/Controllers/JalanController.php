<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JalanController extends Controller
{
    public function store(Request $request)
    {
        $geomJson = $request->input('geom');

        DB::table('jalan')->insert([
            'kondisi'    => $request->kondisi,
            'panjang_km' => $request->panjang_km ?? 0,
            'kecamatan'  => $request->kecamatan,
            'geom'       => DB::raw("ST_GeomFromGeoJSON('{$geomJson}')"),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'ok']);
    }

    public function update(Request $request, $id)
    {
        DB::table('jalan')->where('id', $id)->update([
            'kondisi'    => $request->kondisi,
            'panjang_km' => $request->panjang_km ?? 0,
            'kecamatan'  => $request->kecamatan,
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'ok']);
    }
    public function destroy($id)
    {
        DB::table('jalan')->where('id', $id)->delete();
        return response()->json(['status' => 'ok']);
    }
}
