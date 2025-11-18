<?php

namespace App\Http\Controllers;

use App\Models\Catatan;
use Illuminate\Http\Request;

class CatatanController extends Controller
{
    /**
     * TAMPILKAN CATATAN (DENGAN FILTER)
     * GET /api/catatans
     * GET /api/catatans?user_id=1
     */
    public function index(Request $request)
    {
        $query = Catatan::with('user:id,name'); // Ambil data user-nya juga

        // ---- INI ADALAH LOGIKA FILTER ANDA ----
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        // -------------------------------------

        $catatans = $query->get();
        return response()->json($catatans);
    }

    /**
     * SIMPAN CATATAN BARU
     * POST /api/catatans
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'user_id' => 'required|integer|exists:users,id', // Pastikan user_id ada
        ]);

        $catatan = Catatan::create($validatedData);

        return response()->json($catatan->load('user:id,name'), 201);
    }

    /**
     * TAMPILKAN SATU CATATAN
     * GET /api/catatans/{id}
     */
    public function show(Catatan $catatan)
    {
        return $catatan->load('user:id,name');
    }

    /**
     * UPDATE CATATAN
     * PUT /api/catatans/{id}
     */
    public function update(Request $request, Catatan $catatan)
    {
        $validatedData = $request->validate([
            'judul' => 'sometimes|required|string|max:255',
            'isi' => 'sometimes|required|string',
            // user_id tidak boleh di-update
        ]);

        $catatan->update($validatedData);

        return response()->json($catatan->load('user:id,name'));
    }

    /**
     * HAPUS CATATAN
     * DELETE /api/catatans/{id}
     */
    public function destroy(Catatan $catatan)
    {
        $catatan->delete();
        return response()->json(null, 204);
    }
}