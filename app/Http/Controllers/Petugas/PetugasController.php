<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function index()
    {
        $manifesCount = \App\Models\Penjemputan::where(function($q) {
                $q->where('id_petugas', auth()->id())
                  ->orWhereNull('id_petugas');
            })
            ->where('status', '!=', 'Selesai')
            ->where('status', '!=', 'Batal')
            ->count();

        $riwayatTugas = \App\Models\Penjemputan::with(['user', 'transaksi.jenis_sampah'])
            ->where('id_petugas', auth()->id())
            ->where('status', 'Selesai')
            ->latest()
            ->take(5)
            ->get();
            
        return view('petugas.dashboard', compact('manifesCount', 'riwayatTugas'));
    }

    public function manifest()
    {
        $manifes = \App\Models\Penjemputan::with(['user', 'transaksi.jenis_sampah'])
            ->where(function($q) {
                $q->where('id_petugas', auth()->id())
                  ->orWhereNull('id_petugas');
            })
            ->where('status', '!=', 'Selesai')
            ->where('status', '!=', 'Batal')
            ->latest()
            ->paginate(5);

        return view('petugas.manifest', compact('manifes'));
    }

    public function history()
    {
        $riwayatTugas = \App\Models\Penjemputan::with(['user', 'transaksi.jenis_sampah'])
            ->where('id_petugas', auth()->id())
            ->where('status', 'Selesai')
            ->latest()
            ->paginate(10);

        $stats = [
            'total_tugas' => \App\Models\Penjemputan::where('id_petugas', auth()->id())
                ->where('status', 'Selesai')
                ->count(),
            'total_berat' => \Illuminate\Support\Facades\DB::table('penjemputan')
                ->join('transaksi_sampah', 'penjemputan.id_jemput', '=', 'transaksi_sampah.id_jemput')
                ->where('penjemputan.id_petugas', auth()->id())
                ->where('penjemputan.status', 'Selesai')
                ->sum('transaksi_sampah.berat_aktual'),
        ];

        return view('petugas.history', compact('riwayatTugas', 'stats'));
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
            $jenisSampah = $transaksi->jenis_sampah;
            $totalHarga = $request->berat_aktual * $jenisSampah->harga_per_kg;

            $transaksi->update([
                'berat_aktual' => $request->berat_aktual,
                'total_harga' => $totalHarga,
            ]);

            $pickup->update(['status' => 'Selesai']);
        });

        return redirect()->back()->with('success', 'Timbangan aktual berhasil disimpan!');
    }

    public function profile()
    {
        return view('petugas.profile');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        auth()->user()->update($request->only('no_hp', 'alamat'));
        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}
