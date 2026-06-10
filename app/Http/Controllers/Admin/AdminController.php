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
            
            // Increment Stock in Warehouse
            $transaction->jenis_sampah->increment('stok', $transaction->berat_aktual);

            $saldo = \App\Models\Saldo::firstOrCreate(
                ['id_user' => $transaction->id_user],
                ['saldo_aktif' => 0]
            );
            
            $saldo->increment('saldo_aktif', $transaction->total_harga);
        });

        return redirect()->back()->with('success', 'Transaksi berhasil diverifikasi dan saldo user bertambah!');
    }

    public function listWithdrawals()
    {
        $pendingWithdrawals = \App\Models\PenarikanSaldo::with('user')
            ->where('status', 'Pending')
            ->latest()
            ->get();

        return view('admin.withdrawals', compact('pendingWithdrawals'));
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

    public function createJenisSampah()
    {
        return view('admin.create-price');
    }

    public function storeJenisSampah(Request $request)
    {
        $request->validate([
            'nama_sampah' => 'required|string',
            'harga_per_kg' => 'required|numeric',
            'kategori' => 'required|string',
            'stok' => 'required|numeric|min:0',
        ]);

        \App\Models\JenisSampah::create($request->all());
        return redirect()->route('admin.prices.index')->with('success', 'Jenis sampah berhasil ditambahkan!');
    }

    public function editJenisSampah($id)
    {
        $sampah = \App\Models\JenisSampah::findOrFail($id);
        return view('admin.edit-price', compact('sampah'));
    }

    public function updateJenisSampah(Request $request, $id)
    {
        $request->validate([
            'nama_sampah' => 'required|string',
            'harga_per_kg' => 'required|numeric',
            'kategori' => 'required|string',
            'stok' => 'required|numeric|min:0',
        ]);

        $sampah = \App\Models\JenisSampah::findOrFail($id);
        $sampah->update($request->all());
        return redirect()->route('admin.prices.index')->with('success', 'Data sampah berhasil diperbarui!');
    }

    public function deleteJenisSampah($id)
    {
        \App\Models\JenisSampah::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Jenis sampah berhasil dihapus!');
    }

    public function listUsers(Request $request)
    {
        $query = \App\Models\User::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(5)->withQueryString();
        return view('admin.users-management', compact('users'));
    }

    public function editUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        return view('admin.edit-user', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:User,Admin,Petugas,Mitra',
            'no_hp' => 'nullable|string',
            'alamat' => 'nullable|string',
            'password' => 'nullable|string|min:8',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function deleteUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        $user->delete();
        return redirect()->back()->with('success', 'Pengguna berhasil dihapus!');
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
        
        $order = \Illuminate\Support\Facades\DB::table('mitra_orders')->where('id_order', $id)->first();
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $id, $order) {
            \Illuminate\Support\Facades\DB::table('mitra_orders')
                ->where('id_order', $id)
                ->update([
                    'status' => $request->status,
                    'updated_at' => now()
                ]);

            if ($request->status === 'Selesai' && $order) {
                \App\Models\JenisSampah::where('id_sampah', $order->id_sampah)->decrement('stok', $order->berat_order);
            }
        });
            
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

        $mitraOrders = \Illuminate\Support\Facades\DB::table('mitra_orders')
            ->join('users', 'mitra_orders.id_user', '=', 'users.id')
            ->join('jenis_sampah', 'mitra_orders.id_sampah', '=', 'jenis_sampah.id_sampah')
            ->whereIn('mitra_orders.status', ['Disetujui', 'Selesai'])
            ->select('mitra_orders.*', 'users.name as mitra_name', 'jenis_sampah.nama_sampah', 'jenis_sampah.harga_per_kg')
            ->latest()
            ->get();
            
        return view('admin.ledger', compact('transactions', 'withdrawals', 'mitraOrders'));
    }
}
