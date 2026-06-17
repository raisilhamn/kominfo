<?php

namespace App\Http\Controllers\Api;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::with('jabatan')
            ->orderByRaw("CASE gelar WHEN 'SMA' THEN 1 WHEN 'D3' THEN 2 WHEN 'S1' THEN 3 WHEN 'S2' THEN 4 END")
            ->get();
        return response()->json($pegawai);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'gelar' => 'required|in:SMA,D3,S1,S2',
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
        ]);
        return response()->json(Pegawai::create($validated), 201);
    }

    public function show(Pegawai $pegawai)
    {
        return response()->json($pegawai->load('jabatan'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'gelar' => 'required|in:SMA,D3,S1,S2',
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
        ]);
        $pegawai->update($validated);
        return response()->json($pegawai->load('jabatan'));
    }

    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        return response()->json(null, 204);
    }

    public function gaji(Request $request, Pegawai $pegawai)
    {
        $bulan = $request->query('bulan', now()->format('m'));
        $tahun = $request->query('tahun', now()->format('Y'));

        $presensi = $pegawai->presensi()
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->get();

        $totalAlpa = $presensi->where('status_hadir', 'alpa')->count();
        $totalTerlambat = $presensi->sum('terlambat_menit');
        $totalLembur = $presensi->sum('lembur_menit');

        $potonganAlpa = $totalAlpa * 100000;
        $potonganTerlambat = $totalTerlambat * 2000;
        $totalPotongan = $potonganAlpa + $potonganTerlambat;
        $totalLemburRupiah = $totalLembur * 1000;

        $gajiPokok = $pegawai->jabatan->gaji_pokok;
        $gajiBersih = $gajiPokok - $totalPotongan + $totalLemburRupiah;

        return response()->json([
            'pegawai' => $pegawai->nama,
            'jabatan' => $pegawai->jabatan->nama_jabatan,
            'gaji_pokok' => (float) $gajiPokok,
            'periode' => "$tahun-$bulan",
            'total_hadir' => $presensi->where('status_hadir', 'hadir')->count(),
            'total_alpa' => $totalAlpa,
            'total_terlambat_menit' => $totalTerlambat,
            'total_lembur_menit' => $totalLembur,
            'potongan_alpa' => $potonganAlpa,
            'potongan_terlambat' => $potonganTerlambat,
            'total_potongan' => $totalPotongan,
            'total_lembur_rupiah' => $totalLemburRupiah,
            'gaji_bersih' => $gajiBersih,
        ]);
    }
}
