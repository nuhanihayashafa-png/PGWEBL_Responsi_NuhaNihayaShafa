<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LahanController extends Controller
{
    public function store(Request $request)
    {
        try {
            $geomJson = $request->input('geom');

            DB::table('lahan')->insert([
                'komoditas'  => $request->komoditas,
                'luas_ha'    => $request->luas_ha ?? 0,
                'kecamatan'  => $request->kecamatan,
                'geom'       => DB::raw("ST_GeomFromGeoJSON('{$geomJson}')"),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['status' => 'ok', 'message' => '✨ Data lahan sukses dipasang ke peta!']);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['status' => 'error', 'message' => 'Gagal menyimpan data lahan.'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $data = [
                'komoditas'  => $request->komoditas,
                'luas_ha'    => $request->luas_ha ?? 0,
                'kecamatan'  => $request->kecamatan,
                'updated_at' => now(),
            ];

            if ($request->filled('geom')) {
                $geomJson = $request->input('geom');
                $data['geom'] = DB::raw("ST_GeomFromGeoJSON('{$geomJson}')");
            }

            DB::table('lahan')->where('id', $id)->update($data);

            return response()->json(['status' => 'ok', 'message' => '✏️ Data lahan sukses diperbarui!']);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['status' => 'error', 'message' => 'Gagal memperbarui data lahan.'], 500);
        }
    }
    public function destroy($id)
    {
        try {
            DB::table('lahan')->where('id', $id)->delete();
            return response()->json(['status' => 'ok', 'message' => '🗑️ Data lahan berhasil dihapus dari sistem.']);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['status' => 'error', 'message' => 'Gagal menghapus data lahan.'], 500);
        }
    }
}
