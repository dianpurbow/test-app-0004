<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Jika Request dari React / API / Postman
        if ($request->is('api/*') || $request->wantsJson()) {
            $data = Mahasiswa::latest()->get();
            return response()->json([
                'success' => true,
                'message' => 'List Data Mahasiswa',
                'data'    => $data
            ], 200);
        }

        // 2. Jika Request dari Browser (Web Laravel)
        $mahasiswas = Mahasiswa::latest()->paginate(10);
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|string|max:15|unique:mahasiswas,nim',
            'nama' => 'required|string|max:255',
            'fakultas' => 'required|string|max:100',
        ]);

        $mahasiswa = Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'fakultas' => $request->fakultas,
        ]);

        // Respon React
        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data Berhasil Disimpan!',
                'data'    => $mahasiswa
            ], 201);
        }

        // Respon Web
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if ($request->is('api/*') || $request->wantsJson()) {
            if (!$mahasiswa) return response()->json(['message' => 'Not Found'], 404);
            return response()->json(['success' => true, 'data' => $mahasiswa], 200);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        
        if ($mahasiswa) {
            $mahasiswa->update($request->all());
        }

        // Respon React
        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data Berhasil Diupdate!',
                'data'    => $mahasiswa
            ], 200);
        }

        return redirect()->route('mahasiswa.index')->with('success', 'Data updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        
        if ($mahasiswa) {
            $mahasiswa->delete();
        }

        // Respon React
        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data Berhasil Dihapus!'
            ], 200);
        }

        return redirect()->route('mahasiswa.index')->with('success', 'Data deleted');
    }
}