<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JalanController extends Controller
{
    public function store(Request $request)
    {
        try {
            $geomJson = $request->input('geom');

            DB::table('jalan')->insert([
                'kondisi'    => $request->kondisi,
                'panjang_km' => $request->panjang_km ?? 0,
                'kecamatan'  => $request->kecamatan,
                'geom'       => DB::raw("ST_GeomFromGeoJSON('{$geomJson}')"),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['status' => 'ok', 'message' => '✨ Data jalan sukses dipasang ke peta!']);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['status' => 'error', 'message' => 'Gagal menyimpan data jalan.'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $data = [
                'kondisi'    => $request->kondisi,
                'panjang_km' => $request->panjang_km ?? 0,
                'kecamatan'  => $request->kecamatan,
                'updated_at' => now(),
            ];

            if ($request->filled('geom')) {
                $geomJson = $request->input('geom');
                $data['geom'] = DB::raw("ST_GeomFromGeoJSON('{$geomJson}')");
            }

            DB::table('jalan')->where('id', $id)->update($data);

            return response()->json(['status' => 'ok', 'message' => '✏️ Data jalan sukses diperbarui!']);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['status' => 'error', 'message' => 'Gagal memperbarui data jalan.'], 500);
        }
    }
    public function destroy($id)
    {
        try {
            DB::table('jalan')->where('id', $id)->delete();
            return response()->json(['status' => 'ok', 'message' => '🗑️ Data jalan berhasil dihapus dari sistem.']);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['status' => 'error', 'message' => 'Gagal menghapus data jalan.'], 500);
        }
    }
}
