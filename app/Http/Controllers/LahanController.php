<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LahanController extends Controller
{
    public function store(Request $request)
    {
        $geomJson = $request->input('geom');

        DB::table('lahan')->insert([
            'komoditas'  => $request->komoditas,
            'luas_ha'    => $request->luas_ha ?? 0,
            'kecamatan'  => $request->kecamatan,
            'geom'       => DB::raw("ST_GeomFromGeoJSON('{$geomJson}')"),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'ok']);
    }

    public function update(Request $request, $id)
    {
        DB::table('lahan')->where('id', $id)->update([
            'komoditas'  => $request->komoditas,
            'luas_ha'    => $request->luas_ha ?? 0,
            'kecamatan'  => $request->kecamatan,
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'ok']);
    }
    public function destroy($id)
    {
        DB::table('lahan')->where('id', $id)->delete();
        return response()->json(['status' => 'ok']);
    }
}
