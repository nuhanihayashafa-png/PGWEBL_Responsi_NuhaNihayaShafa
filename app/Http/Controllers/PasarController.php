<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PasarController extends Controller
{
    public function store(Request $request)
    {
        $geomJson = $request->input('geom');
        $foto     = null;

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('foto_pasar', 'public');
            $foto = 'storage/' . $path;
        }

        DB::table('pasar')->insert([
            'nama'        => $request->nama,
            'jenis_pasar' => $request->jenis_pasar,
            'harga_jual'  => $request->harga_jual ?? 0,
            'foto'        => $foto,
            'kecamatan'   => $request->kecamatan,
            'geom'        => DB::raw("ST_GeomFromGeoJSON('{$geomJson}')"),
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return response()->json(['status' => 'ok']);
    }

        public function update(Request $request, $id)
    {
        $data = [
            'nama'        => $request->nama,
            'jenis_pasar' => $request->jenis_pasar,
            'harga_jual'  => $request->harga_jual ?? 0,
            'kecamatan'   => $request->kecamatan,
            'updated_at'  => now(),
        ];

        if ($request->hasFile('foto')) {
            $item = DB::table('pasar')->where('id', $id)->first();
            if ($item && $item->foto) {
                Storage::disk('public')->delete(str_replace('storage/', '', $item->foto));
            }
            $path = $request->file('foto')->store('foto_pasar', 'public');
            $data['foto'] = 'storage/' . $path;
        }

        DB::table('pasar')->where('id', $id)->update($data);

        return response()->json(['status' => 'ok']);
    }
    public function destroy($id)
    {
        $item = DB::table('pasar')->where('id', $id)->first();

        if ($item && $item->foto) {
            Storage::disk('public')->delete(str_replace('storage/', '', $item->foto));
        }

        DB::table('pasar')->where('id', $id)->delete();

        return response()->json(['status' => 'ok']);
    }
}
