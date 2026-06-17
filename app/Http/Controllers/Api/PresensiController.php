<?php

namespace App\Http\Controllers\Api;

use App\Models\Presensi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PresensiController extends Controller
{
    public function index()
    {
        return response()->json(Presensi::with('pegawai')->orderBy('tanggal')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'tanggal' => 'required|date',
            'status_hadir' => 'required|in:hadir,alpa',
            'jam_masuk' => 'nullable|date_format:H:i:s',
            'jam_keluar' => 'nullable|date_format:H:i:s',
            'jam_masuk_normal' => 'nullable|date_format:H:i:s',
            'jam_keluar_normal' => 'nullable|date_format:H:i:s',
        ]);

        $validated['jam_masuk_normal'] ??= '09:00:00';
        $validated['jam_keluar_normal'] ??= '17:00:00';

        if ($validated['status_hadir'] === 'hadir') {
            $validated['terlambat_menit'] = Presensi::hitungTerlambat(
                $validated['jam_masuk'], $validated['jam_masuk_normal']
            );
            $validated['lembur_menit'] = Presensi::hitungLembur(
                $validated['jam_keluar'], $validated['jam_keluar_normal']
            );
        } else {
            $validated['jam_masuk'] = null;
            $validated['jam_keluar'] = null;
            $validated['terlambat_menit'] = 0;
            $validated['lembur_menit'] = 0;
        }

        return response()->json(Presensi::create($validated), 201);
    }

    public function show(Presensi $presensi)
    {
        return response()->json($presensi->load('pegawai'));
    }

    public function update(Request $request, Presensi $presensi)
    {
        $validated = $request->validate([
            'status_hadir' => 'required|in:hadir,alpa',
            'jam_masuk' => 'nullable|date_format:H:i:s',
            'jam_keluar' => 'nullable|date_format:H:i:s',
            'jam_masuk_normal' => 'nullable|date_format:H:i:s',
            'jam_keluar_normal' => 'nullable|date_format:H:i:s',
        ]);

        $validated['jam_masuk_normal'] ??= $presensi->jam_masuk_normal->format('H:i:s');
        $validated['jam_keluar_normal'] ??= $presensi->jam_keluar_normal->format('H:i:s');

        if ($validated['status_hadir'] === 'hadir') {
            $validated['terlambat_menit'] = Presensi::hitungTerlambat(
                $validated['jam_masuk'] ?? $presensi->jam_masuk?->format('H:i:s'),
                $validated['jam_masuk_normal']
            );
            $validated['lembur_menit'] = Presensi::hitungLembur(
                $validated['jam_keluar'] ?? $presensi->jam_keluar?->format('H:i:s'),
                $validated['jam_keluar_normal']
            );
        } else {
            $validated['jam_masuk'] = null;
            $validated['jam_keluar'] = null;
            $validated['terlambat_menit'] = 0;
            $validated['lembur_menit'] = 0;
        }

        $presensi->update($validated);
        return response()->json($presensi->load('pegawai'));
    }

    public function destroy(Presensi $presensi)
    {
        $presensi->delete();
        return response()->json(null, 204);
    }
}
