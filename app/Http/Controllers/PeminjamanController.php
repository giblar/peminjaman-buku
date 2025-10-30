<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of borrowed books.
     */
    public function index()
    {
        $userId = Auth::user()->id;
        $peminjamans = Peminjaman::where('anggota_id', $userId)
            ->where('status_pinjam', 'dipinjam')
            ->with('buku')
            ->get();
        
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::where('id', $id)
            ->where('anggota_id', Auth::user()->id)
            ->where('status_pinjam', 'dipinjam')
            ->firstOrFail();

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update([
                'status_pinjam' => 'dikembalikan',
                'tanggal_kembali' => now(),
            ]);

            $buku = $peminjaman->buku;
            $buku->update([
                'status' => 'tersedia',
                'peminjam_id' => null,
            ]);
        });

        return back()->with('success', 'Buku berhasil dikembalikan!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($id)
    {
        $buku = Buku::findOrFail($id);
        $userId = Auth::user()->id;

        // Check if buku is available
        if ($buku->status != 'tersedia') {
            return response()->json([
                'success' => false,
                'message' => 'Buku sedang dipinjam'
            ], 400);
        }

        // Check if user already has borrowed books (max 2)
        $existingPeminjaman = Peminjaman::where('anggota_id', $userId)
            ->where('status_pinjam', 'dipinjam')
            ->count();

        if ($existingPeminjaman >= 2) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah meminjam 2 buku. Kembalikan terlebih dahulu.'
            ], 400);
        }

        try {
            // Create peminjaman
            DB::transaction(function () use ($buku, $id, $userId) {
                Peminjaman::create([
                    'anggota_id' => $userId,
                    'buku_id' => $id,
                    'tanggal_pinjam' => now(),
                    'status_pinjam' => 'dipinjam',
                ]);

                $buku->update([
                    'status' => 'dipinjam',
                    'peminjam_id' => $userId,
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil dipinjam!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat meminjam buku'
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Peminjaman $peminjaman)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Peminjaman $peminjaman)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Peminjaman $peminjaman)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peminjaman $peminjaman)
    {
        //
    }
}
