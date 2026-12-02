<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Karyawan;
use App\Models\Penilaian;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PenilaianController extends Controller
{
    public function index()
    {
        $departemens = Departemen::orderBy('urutan')->get();
        return view('penilaian.index', compact('departemens'));
    }

    public function show(Departemen $departemen)
    {
        $karyawans = Karyawan::query()
            ->where('departemen_id', $departemen->id)
            ->where('status', 'Aktif')
            ->orderBy('nama')
            ->get();

        return view('penilaian.show', compact('departemen', 'karyawans'));
    }

    public function vote(Request $request)
    {
        $data = $request->validate([
            'karyawan_id' => ['required', 'exists:karyawans,id'],
            'nilai' => ['required', 'in:baik,biasa,buruk'],
        ]);

        $deviceId = $request->cookie('device_id');
        if (!$deviceId) {
            $deviceId = (string) Str::uuid();
            cookie()->queue(cookie('device_id', $deviceId, 60 * 24 * 365));
        }

        $karyawan = Karyawan::findOrFail($data['karyawan_id']);

        $penilaian = Penilaian::firstOrCreate([
            'bidang_id' => $karyawan->departemen_id,
            'device_id' => $deviceId,
            'tanggal' => now()->toDateString(),
        ], [
            'ip_hash' => sha1($request->ip() ?? ''),
        ]);

        $sudah = Rating::where('penilaian_id', $penilaian->id)
            ->where('karyawan_id', $karyawan->id)
            ->exists();

        if ($sudah) {
            return back()->with('warning', 'Anda sudah menilai karyawan ini hari ini.');
        }

        Rating::create([
            'penilaian_id' => $penilaian->id,
            'karyawan_id' => $karyawan->id,
            'nilai' => $data['nilai'],
        ]);

        return redirect()->route('penilaian.thanks');
    }

    public function thanks()
    {
        return view('penilaian.thanks');
    }
}
