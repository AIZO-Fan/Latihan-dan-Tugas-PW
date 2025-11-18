<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::all();
        return response()->json($pegawai);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'jabatan' => 'required|string|max:100',
            'gaji' => 'required|integer|min:0',
        ]);

        $pegawai = Pegawai::create($validated);

        return response()->json([
            'message' => 'Data pegawai berhasil ditambahkan',
            'data' => $pegawai
        ], 201);
    }

    public function show($id)
    {
        $pegawai = Pegawai::find($id);

        if (!$pegawai) {
            return response()->json([
                'message' => 'Pegawai tidak ditemukan'
            ], 404);
        }

        return response()->json($pegawai);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'jabatan' => 'required|string|max:100',
            'gaji' => 'required|integer|min:0',
        ]);

        $pegawai = Pegawai::find($id);

        if (!$pegawai) {
            return response()->json([
                'message' => 'Pegawai tidak ditemukan'
            ], 404);
        }

        $pegawai->update($validated);

        return response()->json([
            'message' => 'Data pegawai berhasil diupdate',
            'data' => $pegawai
        ], 200);
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::find($id);

        if (!$pegawai) {
            return response()->json([
                'message' => 'Pegawai tidak ditemukan'
            ], 404);
        }

        $pegawai->delete();

        $oegawai = Pegawai::findOrFail($id);
        $pegawai->delete();
        return response()->json([
            'message' => 'Data pegawai berhasil dihapus'
        ]);
    }
}
