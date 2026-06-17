<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-sm text-gray-500 mt-1">PT Maju Jaya Teknologi</p>
        </div>
        <div class="flex items-center gap-2">
            <select wire:model.live="bulan" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm">
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}">{{ DateTime::createFromFormat('!m', $m)->format('F') }}</option>
                @endforeach
            </select>
            <select wire:model.live="tahun" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm">
                @foreach(range(2025, now()->year) as $y)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endforeach
            </select>
            <a href="{{ route('pdf.gaji', ['bulan' => $bulan, 'tahun' => $tahun]) }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-lg bg-rose-600 px-3 py-1.5 text-sm font-medium text-white shadow-sm hover:bg-rose-500 transition-colors"><svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg> PDF</a>
            <a href="{{ route('excel.gaji', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-green-600 px-3 py-1.5 text-sm font-medium text-white shadow-sm hover:bg-green-500 transition-colors"><svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Excel</a>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Total Pegawai</p>
            <p class="mt-1 text-3xl font-bold text-gray-900">{{ $this->totalPegawai }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Total Lembur (Rp)</p>
            <p class="mt-1 text-3xl font-bold text-green-600">Rp {{ number_format($this->rekapPresensi['total_lembur_rupiah'], 0, ',', '.') }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ $this->rekapPresensi['total_lembur_menit'] }} menit</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Total Potongan (Rp)</p>
            <p class="mt-1 text-3xl font-bold text-red-600">Rp {{ number_format($this->rekapPresensi['total_potongan'], 0, ',', '.') }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ $this->rekapPresensi['total_alpa'] }} alpa, {{ $this->rekapPresensi['total_terlambat_menit'] }} menit terlambat</p>
        </div>
    </div>

    {{-- Rekap Gaji Table --}}
    <div class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200">
            <h2 class="text-sm font-semibold text-gray-900">Rekap Gaji Bulanan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-500">Pegawai</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-500">Jabatan</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-500">Gaji Pokok</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-500">Potongan</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-500">Lembur</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-500">Gaji Bersih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($this->rekapGaji as $r)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $r->pegawai }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $r->jabatan }}</td>
                            <td class="px-4 py-3 text-right text-gray-900">Rp {{ number_format($r->gaji_pokok, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-red-600">Rp {{ number_format($r->potongan, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-green-600">Rp {{ number_format($r->lembur_rupiah, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-gray-900">Rp {{ number_format($r->gaji_bersih, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
