<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MahasiswaController extends Controller
{
    /**
     * index - Menampilkan semua data
     */
    public function index()
    {
        $mahasiswas = Mahasiswa::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar Data Mahasiswa',
            'data'    => $mahasiswas
        ], 200);
    }

    /**
     * show - Menampilkan detail satu data
     */
    public function show($id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if ($mahasiswa) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Data Mahasiswa',
                'data'    => $mahasiswa
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data Mahasiswa Tidak Ditemukan',
        ], 404);
    }

    /**
     * store - Menambahkan data baru
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'nim'      => 'required|unique:mahasiswas',
            'nama'     => 'required',
            'fakultas' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Simpan data
        $mahasiswa = Mahasiswa::create([
            'nim'      => $request->nim,
            'nama'     => $request->nama,
            'fakultas' => $request->fakultas,
        ]);

        if ($mahasiswa) {
            return response()->json([
                'success' => true,
                'message' => 'Data Berhasil Disimpan',
                'data'    => $mahasiswa
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data Gagal Disimpan',
        ], 409);
    }

    /**
     * update - Mengupdate data
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'nim'      => 'required|unique:mahasiswas,nim,' . $id,
            'nama'     => 'required',
            'fakultas' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $mahasiswa = Mahasiswa::find($id);

        if ($mahasiswa) {
            // Update data
            $mahasiswa->update([
                'nim'      => $request->nim,
                'nama'     => $request->nama,
                'fakultas' => $request->fakultas,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data Berhasil Diupdate',
                'data'    => $mahasiswa
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data Mahasiswa Tidak Ditemukan',
        ], 404);
    }

    /**
     * destroy - Menghapus data
     */
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if ($mahasiswa) {
            $mahasiswa->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data Berhasil Dihapus',
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data Mahasiswa Tidak Ditemukan',
        ], 404);
    }
}
