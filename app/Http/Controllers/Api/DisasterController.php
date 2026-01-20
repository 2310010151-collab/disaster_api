<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Disaster;
use Illuminate\Http\Request;

class DisasterController extends Controller
{
    // Mengambil semua data laporan bencana (Read)
    public function index()
    {
        $data = Disaster::latest()->get();
        return response()->json($data);
    }

    // Menyimpan laporan bencana baru (Create)
    public function store(Request $request)
    {
        $request->validate([
            'jenis_bencana' => 'required',
            'lokasi' => 'required',
            'deskripsi' => 'required',
        ]);

        $disaster = Disaster::create($request->all());
        return response()->json([
            'message' => 'Laporan berhasil dibuat',
            'data' => $disaster
        ], 201);
    }

    // Menampilkan detail satu laporan (Read Detail)
    public function show(Disaster $disaster)
    {
        return response()->json($disaster);
    }

    // Memperbarui laporan (Update)
    public function update(Request $request, Disaster $disaster)
    {
        $disaster->update($request->all());
        return response()->json([
            'message' => 'Laporan berhasil diperbarui',
            'data' => $disaster
        ]);
    }

    // Menghapus laporan (Delete)
    public function destroy(Disaster $disaster)
    {
        $disaster->delete();
        return response()->json([
            'message' => 'Laporan berhasil dihapus'
        ]);
    }
}