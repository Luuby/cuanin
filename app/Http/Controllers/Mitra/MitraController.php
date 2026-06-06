<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    public function index()
    {
        $stokSampah = \App\Models\JenisSampah::withSum(['transaksi as total_stok' => function($query) {
            $query->where('status_konfirmasi', 'Verified');
        }], 'berat_aktual')->get();

        $riwayatOrders = \Illuminate\Support\Facades\DB::table('mitra_orders')
            ->join('jenis_sampah', 'mitra_orders.id_sampah', '=', 'jenis_sampah.id_sampah')
            ->where('mitra_orders.id_user', auth()->id())
            ->select('mitra_orders.*', 'jenis_sampah.nama_sampah')
            ->latest()
            ->get();

        return view('mitra.dashboard', compact('stokSampah', 'riwayatOrders'));
    }

    public function storeOrder(Request $request)
    {
        $request->validate([
            'id_sampah' => 'required|exists:jenis_sampah,id_sampah',
            'berat_order' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
        ]);

        // Simple order logic (storage is implicit for MVP)
        \Illuminate\Support\Facades\DB::table('mitra_orders')->insert([
            'id_user' => auth()->id(),
            'id_sampah' => $request->id_sampah,
            'berat_order' => $request->berat_order,
            'keterangan' => $request->keterangan,
            'status' => 'Pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Permintaan pembelian (B2B) berhasil dikirim!');
    }
}
