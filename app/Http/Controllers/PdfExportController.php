<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Pegawai;
use App\Models\Presensi;
use FPDF;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PdfExportController extends Controller
{
    public function gaji(Request $request)
    {
        $bulan = $request->query('bulan', now()->format('m'));
        $tahun = $request->query('tahun', now()->format('Y'));
        $periode = \Carbon\Carbon::create($tahun, $bulan, 1)->format('F Y');

        $pegawai = Pegawai::with('jabatan')->orderByRaw("CASE gelar WHEN 'SMA' THEN 1 WHEN 'D3' THEN 2 WHEN 'S1' THEN 3 WHEN 'S2' THEN 4 END")->get();

        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(true, 15);

        $this->header($pdf, 'REKAP GAJI BULANAN', $periode);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetFillColor(59, 130, 246);
        $pdf->SetTextColor(255, 255, 255);
        $headers = ['No', 'Pegawai', 'Gelar', 'Jabatan', 'Gaji Pokok', 'Potongan', 'Lembur', 'Gaji Bersih'];
        $w = [8, 55, 18, 45, 35, 35, 30, 35];
        for ($i = 0; $i < count($headers); $i++) {
            $pdf->Cell($w[$i], 8, $headers[$i], 1, 0, 'C', true);
        }
        $pdf->Ln();

        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 9);
        $no = 1;
        $totalPokok = 0; $totalPot = 0; $totalLembur = 0; $totalBersih = 0;

        foreach ($pegawai as $p) {
            $pr = Presensi::where('id_pegawai', $p->id_pegawai)
                ->whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan)->get();
            $alpa = $pr->where('status_hadir', 'alpa')->count();
            $telat = $pr->sum('terlambat_menit');
            $lembur = $pr->sum('lembur_menit');
            $pot = ($alpa * 100000) + ($telat * 2000);
            $lem = $lembur * 1000;
            $bersih = $p->jabatan->gaji_pokok - $pot + $lem;

            $pdf->Cell($w[0], 7, $no++, 1, 0, 'C');
            $pdf->Cell($w[1], 7, $p->nama, 1);
            $pdf->Cell($w[2], 7, $p->gelar, 1, 0, 'C');
            $pdf->Cell($w[3], 7, $p->jabatan->nama_jabatan, 1);
            $pdf->Cell($w[4], 7, number_format($p->jabatan->gaji_pokok, 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell($w[5], 7, number_format($pot, 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell($w[6], 7, number_format($lem, 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell($w[7], 7, number_format($bersih, 0, ',', '.'), 1, 0, 'R');
            $pdf->Ln();

            $totalPokok += $p->jabatan->gaji_pokok;
            $totalPot += $pot;
            $totalLembur += $lem;
            $totalBersih += $bersih;
        }

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetFillColor(220, 220, 220);
        $pdf->Cell($w[0]+$w[1]+$w[2]+$w[3], 8, '  TOTAL', 'LTRB', 0, 'L', true);
        $pdf->Cell($w[4], 8, number_format($totalPokok, 0, ',', '.'), 'LTRB', 0, 'R', true);
        $pdf->Cell($w[5], 8, number_format($totalPot, 0, ',', '.'), 'LTRB', 0, 'R', true);
        $pdf->Cell($w[6], 8, number_format($totalLembur, 0, ',', '.'), 'LTRB', 0, 'R', true);
        $pdf->Cell($w[7], 8, number_format($totalBersih, 0, ',', '.'), 'LTRB', 0, 'R', true);
        $pdf->Ln();

        $this->footer($pdf);
        return $this->output($pdf, "rekap-gaji-$tahun-$bulan.pdf");
    }

    public function jabatan()
    {
        $data = Jabatan::all();
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        $this->header($pdf, 'DATA JABATAN');
        $this->table($pdf, ['ID', 'Nama Jabatan', 'Gaji Pokok'], [15, 100, 75], $data,
            fn ($r, $i) => [$i+1, $r->nama_jabatan, 'Rp ' . number_format($r->gaji_pokok, 0, ',', '.')]
        );
        $this->footer($pdf);
        return $this->output($pdf, 'data-jabatan.pdf');
    }

    public function pegawai(Request $request)
    {
        $q = Pegawai::with('jabatan');
        if ($request->query('q')) {
            $q->where(function ($q) use ($request) {
                $q->where('nama', 'ilike', "%{$request->query('q')}%")
                  ->orWhere('gelar', 'ilike', "%{$request->query('q')}%");
            });
        }
        if ($request->query('g')) {
            $q->where('gelar', $request->query('g'));
        }
        if ($request->query('j')) {
            $q->where('id_jabatan', $request->query('j'));
        }
        $q->orderByRaw("CASE gelar WHEN 'SMA' THEN 1 WHEN 'D3' THEN 2 WHEN 'S1' THEN 3 WHEN 'S2' THEN 4 END");
        $data = $q->get();
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        $this->header($pdf, 'DATA PEGAWAI');
        $this->table($pdf, ['ID', 'Nama', 'Gelar', 'Jabatan'], [15, 70, 25, 80], $data,
            fn ($r, $i) => [$i+1, $r->nama, $r->gelar, $r->jabatan?->nama_jabatan ?? '-']
        );
        $this->footer($pdf);
        return $this->output($pdf, 'data-pegawai.pdf');
    }

    public function presensi(Request $request)
    {
        $query = Presensi::with('pegawai.jabatan')->orderByDesc('tanggal');
        if ($request->query('q')) {
            $query->whereHas('pegawai', fn ($q) => $q->where('nama', 'ilike', "%{$request->query('q')}%"));
        }
        if ($request->query('s')) {
            $query->where('status_hadir', $request->query('s'));
        }
        if ($request->query('p')) {
            $query->where('id_pegawai', $request->query('p'));
        }
        if ($request->query('d')) {
            $query->whereDate('tanggal', $request->query('d'));
        }
        if ($request->query('bulan')) {
            $query->whereMonth('tanggal', $request->query('bulan'));
        }
        if ($request->query('tahun')) {
            $query->whereYear('tanggal', $request->query('tahun'));
        }
        $data = $query->get();

        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        $this->header($pdf, 'DATA PRESENSI');

        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetFillColor(59, 130, 246);
        $pdf->SetTextColor(255, 255, 255);
        $headers = ['No', 'Pegawai', 'Tanggal', 'Status', 'Masuk', 'Keluar', 'Telat(menit)', 'Lembur(menit)'];
        $w = [8, 45, 25, 18, 18, 18, 28, 28];
        for ($i = 0; $i < count($headers); $i++) {
            $pdf->Cell($w[$i], 8, $headers[$i], 1, 0, 'C', true);
        }
        $pdf->Ln();
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 8);
        foreach ($data as $i => $pr) {
            $pdf->Cell($w[0], 6, $i + 1, 1, 0, 'C');
            $pdf->Cell($w[1], 6, $pr->pegawai->nama, 1);
            $pdf->Cell($w[2], 6, $pr->tanggal->format('d/m/Y'), 1, 0, 'C');
            $isAlpa = $pr->status_hadir === 'alpa';
            $pdf->SetTextColor($isAlpa ? 255 : 0, 0, 0);

            $pdf->Cell($w[3], 6, ucfirst($pr->status_hadir), 1, 0, 'C');
            $pdf->SetTextColor(0, 0, 0);
            $pdf->Cell($w[4], 6, $pr->jam_masuk?->format('H:i') ?? '-', 1, 0, 'C');
            $pdf->Cell($w[5], 6, $pr->jam_keluar?->format('H:i') ?? '-', 1, 0, 'C');
            $pdf->Cell($w[6], 6, $pr->terlambat_menit ?: '-', 1, 0, 'C');
            $pdf->Cell($w[7], 6, $pr->lembur_menit ?: '-', 1, 0, 'C');
            $pdf->Ln();
        }
        $this->footer($pdf);
        return $this->output($pdf, 'data-presensi.pdf');
    }

    // ─── HELPERS ──────────────────────────────────────

    protected function header(FPDF $pdf, string $title, ?string $subtitle = null): void
    {
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'PT MAJU JAYA TEKNOLOGI', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 6, 'Software Development Company', 0, 1, 'C');
        $pdf->Ln(2);
        $pdf->SetFont('Arial', 'B', 13);
        $pdf->Cell(0, 8, $title, 0, 1, 'C');
        if ($subtitle) {
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell(0, 6, 'Periode: ' . $subtitle, 0, 1, 'C');
        }
        $pdf->Ln(3);
    }

    protected function footer(FPDF $pdf): void
    {
        $pdf->Ln(5);
        $pdf->SetFont('Arial', '', 8);
        $pdf->SetTextColor(128, 128, 128);
        $pdf->Cell(0, 4, 'Dicetak pada ' . now()->format('d/m/Y H:i') . ' | PT Maju Jaya Teknologi', 0, 1, 'C');
    }

    protected function table(FPDF $pdf, array $headers, array $widths, $data, callable $rowFn): void
    {
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetFillColor(59, 130, 246);
        $pdf->SetTextColor(255, 255, 255);
        for ($i = 0; $i < count($headers); $i++) {
            $pdf->Cell($widths[$i], 8, $headers[$i], 1, 0, 'C', true);
        }
        $pdf->Ln();
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 9);
        foreach ($data as $i => $r) {
            $row = $rowFn($r, $i);
            for ($j = 0; $j < count($row); $j++) {
                $pdf->Cell($widths[$j], 7, (string) $row[$j], 1, 0, $j === 0 ? 'C' : '');
            }
            $pdf->Ln();
        }
    }

    protected function output(FPDF $pdf, string $filename)
    {
        return response($pdf->Output('S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}
