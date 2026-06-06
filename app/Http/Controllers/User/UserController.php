<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $jenisSampah = \App\Models\JenisSampah::all();
        $saldo = auth()->user()->saldo;
        $riwayatPenjemputan = auth()->user()->penjemputan()->with('transaksi')->latest()->take(5)->get();
        $riwayatPenarikan = auth()->user()->penarikanSaldo()->latest()->take(5)->get();
        
        return view('user.dashboard', compact('jenisSampah', 'saldo', 'riwayatPenjemputan', 'riwayatPenarikan'));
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

        return redirect()->back()->with('success', 'Booking penjemputan berhasil dibuat!');
    }

    public function storeWithdrawal(Request $request)
    {
        $request->validate([
            'nominal' => 'required|integer|min:10000',
            'metode_pembayaran' => 'required|string',
            'nomor_rekening' => 'required|string',
            'atas_nama' => 'required|string',
        ]);

        $saldo = auth()->user()->saldo;

        if (!$saldo || $saldo->saldo_aktif < $request->nominal) {
            return redirect()->back()->with('error', 'Saldo tidak mencukupi!');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $saldo) {
            \App\Models\PenarikanSaldo::create([
                'id_user' => auth()->id(),
                'nominal' => $request->nominal,
                'metode_pembayaran' => $request->metode_pembayaran,
                'nomor_rekening' => $request->nomor_rekening,
                'atas_nama' => $request->atas_nama,
                'status' => 'Pending',
            ]);

            $saldo->decrement('saldo_aktif', $request->nominal);
        });

        return redirect()->back()->with('success', 'Permintaan penarikan saldo berhasil diajukan!');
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
