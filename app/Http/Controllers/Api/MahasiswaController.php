<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    // READ ALL (GET /api/mahasiswa)
    public function index()
    {
        $data = Mahasiswa::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar data mahasiswa',
            'data'    => $data,
        ], 200);
    }

    // CREATE (POST /api/mahasiswa)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'      => 'required|string|max:20|unique:mahasiswas,nim',
            'nama'     => 'required|string|max:100',
            'jurusan'  => 'required|string|max:100',
            'angkatan' => 'required|integer|digits:4|min:1990|max:' . (date('Y') + 1),
        ]);

        $mahasiswa = Mahasiswa::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil ditambahkan',
            'data'    => $mahasiswa,
        ], 201);
    }

    // READ ONE (GET /api/mahasiswa/{id})
    public function show($id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data mahasiswa tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data mahasiswa',
            'data'    => $mahasiswa,
        ], 200);
    }

    // UPDATE (PUT/PATCH /api/mahasiswa/{id})
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data mahasiswa tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'nim'      => ['required', 'string', 'max:20', Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa->id)],
            'nama'     => 'required|string|max:100',
            'jurusan'  => 'required|string|max:100',
            'angkatan' => 'required|integer|digits:4|min:1990|max:' . (date('Y') + 1),
        ]);

        $mahasiswa->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil diperbarui',
            'data'    => $mahasiswa,
        ], 200);
    }

    // DELETE (DELETE /api/mahasiswa/{id})
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data mahasiswa tidak ditemukan',
            ], 404);
        }

        $mahasiswa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil dihapus',
        ], 200);
    }
}