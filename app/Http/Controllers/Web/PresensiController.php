<?php

namespace App\Http\Controllers\Web;

use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PresensiController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'tanggal' => 'required|date',
            'status_hadir' => 'required|in:hadir,alpa',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_keluar' => 'nullable|date_format:H:i',
            'jam_masuk_normal' => 'nullable|date_format:H:i',
            'jam_keluar_normal' => 'nullable|date_format:H:i',
        ]);

        $validated['jam_masuk_normal'] = ($validated['jam_masuk_normal'] ?? '09:00') . ':00';
        $validated['jam_keluar_normal'] = ($validated['jam_keluar_normal'] ?? '17:00') . ':00';

        if ($validated['status_hadir'] === 'hadir') {
            $validated['jam_masuk'] = ($validated['jam_masuk'] ?? '09:00') . ':00';
            $validated['jam_keluar'] = ($validated['jam_keluar'] ?? '17:00') . ':00';
            $validated['terlambat_menit'] = Presensi::hitungTerlambat($validated['jam_masuk'], $validated['jam_masuk_normal']);
            $validated['lembur_menit'] = Presensi::hitungLembur($validated['jam_keluar'], $validated['jam_keluar_normal']);
        } else {
            $validated['jam_masuk'] = null;
            $validated['jam_keluar'] = null;
            $validated['terlambat_menit'] = 0;
            $validated['lembur_menit'] = 0;
        }

        Presensi::create($validated);
        return redirect()->route('presensi.index')->with('success', 'Presensi created.');
    }

    public function update(Request $request, Presensi $presensi)
    {
        $validated = $request->validate([
            'status_hadir' => 'required|in:hadir,alpa',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_keluar' => 'nullable|date_format:H:i',
            'jam_masuk_normal' => 'nullable|date_format:H:i',
            'jam_keluar_normal' => 'nullable|date_format:H:i',
        ]);

        $validated['jam_masuk_normal'] = ($validated['jam_masuk_normal'] ?? $presensi->jam_masuk_normal?->format('H:i') ?? '09:00') . ':00';
        $validated['jam_keluar_normal'] = ($validated['jam_keluar_normal'] ?? $presensi->jam_keluar_normal?->format('H:i') ?? '17:00') . ':00';

        if ($validated['status_hadir'] === 'hadir') {
            $validated['jam_masuk'] = ($validated['jam_masuk'] ?? $presensi->jam_masuk?->format('H:i') ?? '09:00') . ':00';
            $validated['jam_keluar'] = ($validated['jam_keluar'] ?? $presensi->jam_keluar?->format('H:i') ?? '17:00') . ':00';
            $validated['terlambat_menit'] = Presensi::hitungTerlambat($validated['jam_masuk'], $validated['jam_masuk_normal']);
            $validated['lembur_menit'] = Presensi::hitungLembur($validated['jam_keluar'], $validated['jam_keluar_normal']);
        } else {
            $validated['jam_masuk'] = null;
            $validated['jam_keluar'] = null;
            $validated['terlambat_menit'] = 0;
            $validated['lembur_menit'] = 0;
        }

        $presensi->update($validated);
        return redirect()->route('presensi.index')->with('success', 'Presensi updated.');
    }

    public function destroy(Presensi $presensi)
    {
        $presensi->delete();
        return redirect()->route('presensi.index')->with('success', 'Presensi deleted.');
    }
}
