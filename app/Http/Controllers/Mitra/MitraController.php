<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    public function index()
    {
        $stokSampah = \App\Models\JenisSampah::where('stok', '>', 0)
            ->select('*', \Illuminate\Support\Facades\DB::raw('stok as total_stok'))
            ->limit(3)
            ->get();

        $riwayatOrders = \Illuminate\Support\Facades\DB::table('mitra_orders')
            ->join('jenis_sampah', 'mitra_orders.id_sampah', '=', 'jenis_sampah.id_sampah')
            ->where('mitra_orders.id_user', auth()->id())
            ->select('mitra_orders.*', 'jenis_sampah.nama_sampah')
            ->latest()
            ->limit(5)
            ->get();

        return view('mitra.dashboard', compact('stokSampah', 'riwayatOrders'));
    }

    public function catalog()
    {
        $stokSampah = \App\Models\JenisSampah::where('stok', '>', 0)
            ->select('*', \Illuminate\Support\Facades\DB::raw('stok as total_stok'))
            ->get();

        return view('mitra.catalog', compact('stokSampah'));
    }

    public function history()
    {
        $riwayatOrders = \Illuminate\Support\Facades\DB::table('mitra_orders')
            ->join('jenis_sampah', 'mitra_orders.id_sampah', '=', 'jenis_sampah.id_sampah')
            ->where('mitra_orders.id_user', auth()->id())
            ->select('mitra_orders.*', 'jenis_sampah.nama_sampah')
            ->latest()
            ->paginate(10); // Changed to paginate for better performance

        $stats = [
            'total_order' => \Illuminate\Support\Facades\DB::table('mitra_orders')
                ->where('id_user', auth()->id())
                ->count(),
            'total_berat' => \Illuminate\Support\Facades\DB::table('mitra_orders')
                ->where('id_user', auth()->id())
                ->where('status', 'Selesai')
                ->sum('berat_order'),
        ];

        return view('mitra.history', compact('riwayatOrders', 'stats'));
    }

    public function profile()
    {
        return view('mitra.profile');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'no_hp' => 'nullable|string',
            'alamat' => 'nullable|string',
        ]);

        auth()->user()->update($request->only('no_hp', 'alamat'));

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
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
