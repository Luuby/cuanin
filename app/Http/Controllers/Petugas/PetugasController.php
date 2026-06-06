<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function index()
    {
        $manifes = \App\Models\Penjemputan::with(['user', 'transaksi.jenis_sampah'])
            ->where(function($q) {
                $q->where('id_petugas', auth()->id())
                  ->orWhereNull('id_petugas');
            })
            ->where('status', '!=', 'Selesai')
            ->where('status', '!=', 'Batal')
            ->latest()
            ->get();

        $riwayatTugas = \App\Models\Penjemputan::with(['user', 'transaksi.jenis_sampah'])
            ->where('id_petugas', auth()->id())
            ->where('status', 'Selesai')
            ->latest()
            ->take(10)
            ->get();
            
        return view('petugas.dashboard', compact('manifes', 'riwayatTugas'));
    }

    public function processPickup($id)
    {
        $pickup = \App\Models\Penjemputan::findOrFail($id);
        $pickup->update([
            'id_petugas' => auth()->id(),
            'status' => 'Diproses'
        ]);
        
        return redirect()->back()->with('success', 'Pickup sedang diproses!');
    }

    public function updateWeight(Request $request, $id)
    {
        $request->validate([
            'berat_aktual' => 'required|numeric|min:0',
        ]);

        $pickup = \App\Models\Penjemputan::with('transaksi.jenis_sampah')->findOrFail($id);
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $pickup) {
            $transaksi = $pickup->transaksi->first();
            $totalHarga = $request->berat_aktual * $transaksi->jenis_sampah->harga_per_kg;

            $transaksi->update([
                'berat_aktual' => $request->berat_aktual,
                'total_harga' => $totalHarga,
            ]);

            $pickup->update(['status' => 'Selesai']);
        });

        return redirect()->back()->with('success', 'Timbangan aktual berhasil disimpan!');
    }
}
