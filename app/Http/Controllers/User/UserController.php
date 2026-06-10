<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $totalCuan = auth()->user()->transaksi()->where('status_konfirmasi', 'Verified')->sum('total_harga');
        $totalWd = auth()->user()->penarikanSaldo()->whereIn('status', ['Pending', 'Selesai'])->sum('nominal');
        $saldoAktif = $totalCuan - $totalWd;
        
        $saldo = (object)['saldo_aktif' => $saldoAktif];
        $recentAktivitas = auth()->user()->penjemputan()->with('transaksi')->latest()->take(3)->get();
        
        return view('user.dashboard', compact('saldo', 'recentAktivitas'));
    }

    public function booking()
    {
        $jenisSampah = \App\Models\JenisSampah::all();
        return view('user.booking', compact('jenisSampah'));
    }

    public function withdrawal()
    {
        $totalCuan = auth()->user()->transaksi()->where('status_konfirmasi', 'Verified')->sum('total_harga');
        $totalWd = auth()->user()->penarikanSaldo()->whereIn('status', ['Pending', 'Selesai'])->sum('nominal');
        $saldoAktif = $totalCuan - $totalWd;
        
        $saldo = (object)['saldo_aktif' => $saldoAktif];
        $riwayatPenarikan = auth()->user()->penarikanSaldo()->latest()->get();

        return view('user.withdrawal', compact('saldo', 'riwayatPenarikan'));
    }

    public function history()
    {
        $riwayatPenjemputan = auth()->user()->penjemputan()->with('transaksi')->latest()->get();
        $riwayatPenarikan = auth()->user()->penarikanSaldo()->latest()->get();
        
        $totalCuan = auth()->user()->transaksi()->where('status_konfirmasi', 'Verified')->sum('total_harga');
        $totalWd = auth()->user()->penarikanSaldo()->whereIn('status', ['Pending', 'Selesai'])->sum('nominal');
        $saldoAktif = $totalCuan - $totalWd;
        
        $saldo = (object)['saldo_aktif' => $saldoAktif];

        return view('user.history', compact('riwayatPenjemputan', 'riwayatPenarikan', 'saldo', 'totalCuan', 'totalWd'));
    }

    public function profile()
    {
        return view('user.profile');
    }

    public function storeBooking(Request $request)
    {
        $request->validate([
            'id_sampah' => 'required|exists:jenis_sampah,id_sampah',
            'berat_estimasi' => 'required|numeric|min:0.1',
            'tanggal_jemput' => 'required|date|after_or_equal:today',
            'alamat_jemput' => 'required|string',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            $penjemputan = \App\Models\Penjemputan::create([
                'id_user' => auth()->id(),
                'tanggal_jemput' => $request->tanggal_jemput,
                'alamat_jemput' => $request->alamat_jemput,
                'status' => 'Menunggu',
            ]);

            \App\Models\TransaksiSampah::create([
                'id_user' => auth()->id(),
                'id_jemput' => $penjemputan->id_jemput,
                'id_sampah' => $request->id_sampah,
                'berat_estimasi' => $request->berat_estimasi,
                'status_konfirmasi' => 'Pending',
            ]);
        });

        return redirect()->route('user.history')->with('success', 'Booking penjemputan berhasil dibuat! Silahkan cek riwayat.');
    }

    public function storeWithdrawal(Request $request)
    {
        $request->validate([
            'nominal' => 'required|integer|min:10000',
            'metode_pembayaran' => 'required|string',
            'nomor_rekening' => 'required|string',
            'atas_nama' => 'required|string',
        ]);

        $totalCuan = auth()->user()->transaksi()->where('status_konfirmasi', 'Verified')->sum('total_harga');
        $totalWd = auth()->user()->penarikanSaldo()->whereIn('status', ['Pending', 'Selesai'])->sum('nominal');
        $saldoAktif = $totalCuan - $totalWd;

        if ($saldoAktif < $request->nominal) {
            return redirect()->back()->with('error', 'Saldo tidak mencukupi!');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            \App\Models\PenarikanSaldo::create([
                'id_user' => auth()->id(),
                'nominal' => $request->nominal,
                'metode_pembayaran' => $request->metode_pembayaran,
                'nomor_rekening' => $request->nomor_rekening,
                'atas_nama' => $request->atas_nama,
                'status' => 'Pending',
            ]);

            // Note: We don't decrement saldos table here as we move to dynamic calculation.
            // If the projects still uses saldos table elsewhere, we should keep it in sync, 
            // but the user wants it "berdasarkan sampah yang sudah di setor".
            
            $saldo = \App\Models\Saldo::firstOrCreate(['id_user' => auth()->id()]);
            $saldo->decrement('saldo_aktif', $request->nominal);
        });

        return redirect()->route('user.withdrawal')->with('success', 'Permintaan penarikan saldo berhasil diajukan!');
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
}
