<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ExcelController extends Controller
{
    public function gaji(Request $request)
    {
        $bulan = $request->query('bulan', now()->format('m'));
        $tahun = $request->query('tahun', now()->format('Y'));
        $path = (new ExcelExport)->gaji((int) $bulan, (int) $tahun);
        return response()->download($path)->deleteFileAfterSend(true);
    }

    public function jabatan()
    {
        $path = (new ExcelExport)->jabatan();
        return response()->download($path)->deleteFileAfterSend(true);
    }

    public function pegawai()
    {
        $path = (new ExcelExport)->pegawai();
        return response()->download($path)->deleteFileAfterSend(true);
    }

    public function presensi(Request $request)
    {
        $bulan = $request->query('bulan') ? (int) $request->query('bulan') : null;
        $tahun = $request->query('tahun') ? (int) $request->query('tahun') : null;
        $path = (new ExcelExport)->presensi($bulan, $tahun);
        return response()->download($path)->deleteFileAfterSend(true);
    }
}
