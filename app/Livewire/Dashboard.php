<?php

namespace App\Livewire;

use App\Models\Jabatan;
use App\Models\Pegawai;
use App\Models\Presensi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard')]
class Dashboard extends Component
{
    public int $bulan;
    public int $tahun;

    public function mount(): void
    {
        $this->bulan = (int) request()->query('bulan', 1);
        $this->tahun = (int) request()->query('tahun', 2025);
    }

    #[Computed]
    public function totalPegawai(): int
    {
        if (Auth::user()->hasRole('admin')) {
            return Pegawai::count();
        }
        return 1;
    }

    #[Computed]
    public function rekapPresensi()
    {
        $query = Presensi::query()
            ->whereYear('tanggal', $this->tahun)
            ->whereMonth('tanggal', $this->bulan);

        // if (!Auth::user()->hasRole('admin')) {
        //     $pegawai = Pegawai::where('id_pegawai', Auth::id())->first();
        //     if ($pegawai) {
        //         $query->where('id_pegawai', $pegawai->id_pegawai);
        //     }
        // }

        $data = $query->select(
            DB::raw('SUM(terlambat_menit) as total_terlambat'),
            DB::raw('SUM(lembur_menit) as total_lembur'),
            DB::raw("SUM(CASE WHEN status_hadir = 'alpa' THEN 1 ELSE 0 END) as total_alpa"),
        )->first();

        $totalTerlambat = (int) ($data->total_terlambat ?? 0);
        $totalLembur = (int) ($data->total_lembur ?? 0);
        $totalAlpa = (int) ($data->total_alpa ?? 0);

        return [
            'total_terlambat_menit' => $totalTerlambat,
            'total_lembur_menit' => $totalLembur,
            'total_alpa' => $totalAlpa,
            'potongan_terlambat' => $totalTerlambat * 2000,
            'potongan_alpa' => $totalAlpa * 100000,
            'total_potongan' => ($totalTerlambat * 2000) + ($totalAlpa * 100000),
            'total_lembur_rupiah' => $totalLembur * 1000,
        ];
    }

    #[Computed]
    public function rekapGaji()
    {
        $pegawai = Pegawai::with('jabatan');

        // if (!Auth::user()->hasRole('admin')) {
        //     $pegawai = $pegawai->where('id_pegawai', Auth::id());
        // }

        return $pegawai->get()->map(function ($p) {
            $presensi = Presensi::where('id_pegawai', $p->id_pegawai)
                ->whereYear('tanggal', $this->tahun)
                ->whereMonth('tanggal', $this->bulan)
                ->get();

            $totalAlpa = $presensi->where('status_hadir', 'alpa')->count();
            $totalTerlambat = $presensi->sum('terlambat_menit');
            $totalLembur = $presensi->sum('lembur_menit');

            $potongan = ($totalAlpa * 100000) + ($totalTerlambat * 2000);
            $lemburRupiah = $totalLembur * 1000;
            $gajiBersih = $p->jabatan->gaji_pokok - $potongan + $lemburRupiah;

            return (object) [
                'pegawai' => $p->nama,
                'gelar' => $p->gelar,
                'jabatan' => $p->jabatan->nama_jabatan,
                'gaji_pokok' => (float) $p->jabatan->gaji_pokok,
                'total_alpa' => $totalAlpa,
                'total_terlambat' => $totalTerlambat,
                'total_lembur' => $totalLembur,
                'potongan' => $potongan,
                'lembur_rupiah' => $lemburRupiah,
                'gaji_bersih' => $gajiBersih,
            ];
        });
    }

    public function render()
    {
        return view('livewire.dashboard')
            ->layout('layouts.app');
    }
}
