<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LaporanController extends Controller
{
    public function export(Request $request)
    {
        $bulan = $request->query('bulan', now()->format('m'));
        $tahun = $request->query('tahun', now()->format('Y'));

        $pegawai = Pegawai::with('jabatan')->get();

        $callback = function () use ($pegawai, $bulan, $tahun) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Pegawai', 'Jabatan', 'Gaji Pokok', 'Total Potongan', 'Total Lembur', 'Gaji Bersih']);

            foreach ($pegawai as $p) {
                $presensi = Presensi::where('id_pegawai', $p->id_pegawai)
                    ->whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan)->get();

                $totalAlpa = $presensi->where('status_hadir', 'alpa')->count();
                $totalTerlambat = $presensi->sum('terlambat_menit');
                $totalLembur = $presensi->sum('lembur_menit');

                $potongan = ($totalAlpa * 100000) + ($totalTerlambat * 2000);
                $lemburRupiah = $totalLembur * 1000;
                $gajiBersih = $p->jabatan->gaji_pokok - $potongan + $lemburRupiah;

                fputcsv($handle, [
                    $p->nama,
                    $p->jabatan->nama_jabatan,
                    $p->jabatan->gaji_pokok,
                    $potongan,
                    $lemburRupiah,
                    $gajiBersih,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"rekap-gaji-$tahun-$bulan.csv\"",
        ]);
    }
}
