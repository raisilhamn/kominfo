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

    public function pegawai(Request $request)
    {
        $path = (new ExcelExport)->pegawai(
            $request->query('q'),
            $request->query('g'),
            $request->query('j')
        );
        return response()->download($path)->deleteFileAfterSend(true);
    }

    public function presensi(Request $request)
    {
        $path = (new ExcelExport)->presensi(
            $request->query('q'),
            $request->query('s'),
            $request->query('p'),
            $request->query('d'),
            $request->query('bulan') ? (int) $request->query('bulan') : null,
            $request->query('tahun') ? (int) $request->query('tahun') : null
        );
        return response()->download($path)->deleteFileAfterSend(true);
    }
}
