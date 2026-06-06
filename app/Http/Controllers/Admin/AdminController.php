<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total_kg' => \App\Models\TransaksiSampah::where('status_konfirmasi', 'Verified')->sum('berat_aktual'),
            'total_cuan' => \App\Models\TransaksiSampah::where('status_konfirmasi', 'Verified')->sum('total_harga'),
            'pending_pickup' => \App\Models\Penjemputan::where('status', 'Menunggu')->count(),
            'pending_wd' => \App\Models\PenarikanSaldo::where('status', 'Pending')->count(),
        ];

        $pendingTransactions = \App\Models\TransaksiSampah::with(['user', 'penjemputan', 'jenis_sampah'])
            ->where('status_konfirmasi', 'Pending')
            ->whereNotNull('berat_aktual')
            ->latest()
            ->get();

        $pendingWithdrawals = \App\Models\PenarikanSaldo::with('user')
            ->where('status', 'Pending')
            ->latest()
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingTransactions', 'pendingWithdrawals'));
    }

    public function verifyTransaction($id)
    {
        $transaction = \App\Models\TransaksiSampah::findOrFail($id);
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($transaction) {
            $transaction->update(['status_konfirmasi' => 'Verified']);
            
            $saldo = \App\Models\Saldo::firstOrCreate(
                ['id_user' => $transaction->id_user],
                ['saldo_aktif' => 0]
            );
            
            $saldo->increment('saldo_aktif', $transaction->total_harga);
        });

        return redirect()->back()->with('success', 'Transaksi berhasil diverifikasi dan saldo user bertambah!');
    }

    public function confirmWithdrawal(Request $request, $id)
    {
        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $wd = \App\Models\PenarikanSaldo::findOrFail($id);

        if ($request->hasFile('bukti_transfer')) {
            $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');
            
            $wd->update([
                'bukti_transfer' => $path,
                'status' => 'Selesai'
            ]);
        }

        return redirect()->back()->with('success', 'Penarikan saldo berhasil dikonfirmasi!');
    }

    public function rejectWithdrawal(Request $request, $id)
    {
        $request->validate(['alasan_ditolak' => 'required|string']);

        $wd = \App\Models\PenarikanSaldo::findOrFail($id);
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($wd, $request) {
            $wd->update([
                'status' => 'Ditolak',
                'alasan_ditolak' => $request->alasan_ditolak
            ]);

            // Refund saldo
            $saldo = \App\Models\Saldo::where('id_user', $wd->id_user)->first();
            $saldo->increment('saldo_aktif', $wd->nominal);
        });

        return redirect()->back()->with('success', 'Permintaan penarikan saldo ditolak dan saldo dikembalikan.');
    }

    public function listJenisSampah()
    {
        $jenisSampah = \App\Models\JenisSampah::all();
        return view('admin.price-management', compact('jenisSampah'));
    }

    public function storeJenisSampah(Request $request)
    {
        $request->validate([
            'nama_sampah' => 'required|string',
            'harga_per_kg' => 'required|numeric',
            'kategori' => 'required|string',
        ]);

        \App\Models\JenisSampah::create($request->all());
        return redirect()->back()->with('success', 'Jenis sampah berhasil ditambahkan!');
    }

    public function updateJenisSampah(Request $request, $id)
    {
        $request->validate([
            'nama_sampah' => 'required|string',
            'harga_per_kg' => 'required|numeric',
            'kategori' => 'required|string',
        ]);

        $sampah = \App\Models\JenisSampah::findOrFail($id);
        $sampah->update($request->all());
        return redirect()->back()->with('success', 'Harga sampah berhasil diperbarui!');
    }

    public function deleteJenisSampah($id)
    {
        \App\Models\JenisSampah::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Jenis sampah berhasil dihapus!');
    }

    public function listUsers()
    {
        $users = \App\Models\User::latest()->get();
        return view('admin.users-management', compact('users'));
    }

    public function listOrders()
    {
        $orders = \Illuminate\Support\Facades\DB::table('mitra_orders')
            ->join('users', 'mitra_orders.id_user', '=', 'users.id')
            ->join('jenis_sampah', 'mitra_orders.id_sampah', '=', 'jenis_sampah.id_sampah')
            ->select('mitra_orders.*', 'users.name as mitra_name', 'jenis_sampah.nama_sampah')
            ->latest()
            ->get();
            
        return view('admin.mitra-orders', compact('orders'));
    }
    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Disetujui,Ditolak,Selesai']);
        
        \Illuminate\Support\Facades\DB::table('mitra_orders')
            ->where('id_order', $id)
            ->update([
                'status' => $request->status,
                'updated_at' => now()
            ]);
            
        return redirect()->back()->with('success', 'Status pesanan mitra berhasil diperbarui!');
    }
    public function ledger()
    {
        $transactions = \App\Models\TransaksiSampah::with(['user', 'jenis_sampah'])
            ->where('status_konfirmasi', 'Verified')
            ->latest()
            ->get();
            
        $withdrawals = \App\Models\PenarikanSaldo::with('user')
            ->where('status', 'Selesai')
            ->latest()
            ->get();
            
        return view('admin.ledger', compact('transactions', 'withdrawals'));
    }
}
