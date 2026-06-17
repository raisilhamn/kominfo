<?php

namespace App\Exports;

use App\Models\Jabatan;
use App\Models\Pegawai;
use App\Models\Presensi;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Row;

class ExcelExport
{
    private function generate(string $filename, array $header, \Closure $rows): string
    {
        $path = sys_get_temp_dir() . '/' . $filename . '_' . time() . '.xlsx';
        $writer = new Writer();
        $writer->openToFile($path);
        $writer->addRow(Row::fromValues($header));
        $rows($writer);
        $writer->close();
        return $path;
    }

    public function gaji(int $bulan, int $tahun): string
    {
        return $this->generate("gaji_$bulan-$tahun", ['Pegawai', 'Jabatan', 'Gaji Pokok', 'Potongan', 'Lembur', 'Gaji Bersih'], function ($writer) use ($bulan, $tahun) {
            $pegawai = Pegawai::with('jabatan')->orderByRaw("CASE gelar WHEN 'SMA' THEN 1 WHEN 'D3' THEN 2 WHEN 'S1' THEN 3 WHEN 'S2' THEN 4 END")->get();
            foreach ($pegawai as $p) {
                $pr = Presensi::where('id_pegawai', $p->id_pegawai)->whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan)->get();
                $alpa = $pr->where('status_hadir', 'alpa')->count();
                $telat = $pr->sum('terlambat_menit');
                $lembur = $pr->sum('lembur_menit');
                $pot = ($alpa * 100000) + ($telat * 2000);
                $lem = $lembur * 1000;
                $bersih = $p->jabatan->gaji_pokok - $pot + $lem;
                $writer->addRow(Row::fromValues([$p->nama, $p->jabatan->nama_jabatan, (float) $p->jabatan->gaji_pokok, $pot, $lem, $bersih]));
            }
        });
    }

    public function jabatan(): string
    {
        return $this->generate('jabatan', ['ID', 'Nama Jabatan', 'Gaji Pokok'], function ($writer) {
            foreach (Jabatan::all() as $j) {
                $writer->addRow(Row::fromValues([$j->id_jabatan, $j->nama_jabatan, (float) $j->gaji_pokok]));
            }
        });
    }

    public function pegawai(?string $search = null, ?string $gelar = null, ?int $jabatan = null): string
    {
        return $this->generate('pegawai', ['ID', 'Nama', 'Gelar', 'Jabatan'], function ($writer) use ($search, $gelar, $jabatan) {
            $q = Pegawai::with('jabatan');
            if ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('nama', 'ilike', "%{$search}%")->orWhere('gelar', 'ilike', "%{$search}%");
                });
            }
            if ($gelar) $q->where('gelar', $gelar);
            if ($jabatan) $q->where('id_jabatan', $jabatan);
            $q->orderByRaw("CASE gelar WHEN 'SMA' THEN 1 WHEN 'D3' THEN 2 WHEN 'S1' THEN 3 WHEN 'S2' THEN 4 END");
            foreach ($q->get() as $p) {
                $writer->addRow(Row::fromValues([$p->id_pegawai, $p->nama, $p->gelar, $p->jabatan?->nama_jabatan ?? '-']));
            }
        });
    }

    public function presensi(?string $search = null, ?string $status = null, ?int $pegawaiId = null, ?string $date = null, ?int $bulan = null, ?int $tahun = null): string
    {
        return $this->generate('presensi', ['Pegawai', 'Tanggal', 'Status', 'Masuk', 'Keluar', 'Telat(menit)', 'Lembur(menit)'], function ($writer) use ($search, $status, $pegawaiId, $date, $bulan, $tahun) {
            $q = Presensi::with('pegawai');
            if ($search) {
                $q->whereHas('pegawai', fn ($q) => $q->where('nama', 'ilike', "%{$search}%"));
            }
            if ($status) $q->where('status_hadir', $status);
            if ($pegawaiId) $q->where('id_pegawai', $pegawaiId);
            if ($date) $q->whereDate('tanggal', $date);
            if ($bulan) $q->whereMonth('tanggal', $bulan);
            if ($tahun) $q->whereYear('tanggal', $tahun);
            $q->orderByDesc('tanggal');
            foreach ($q->get() as $pr) {
                $writer->addRow(Row::fromValues([
                    $pr->pegawai->nama, $pr->tanggal->format('d/m/Y'), ucfirst($pr->status_hadir),
                    $pr->jam_masuk?->format('H:i') ?? '-', $pr->jam_keluar?->format('H:i') ?? '-',
                    $pr->terlambat_menit ?: '-', $pr->lembur_menit ?: '-',
                ]));
            }
        });
    }
}
