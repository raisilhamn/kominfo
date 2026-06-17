<div>
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Data Jabatan</h1><p class="text-sm text-gray-500 mt-1">Master data jabatan dan gaji pokok</p></div>
        <div class="flex items-center gap-2">
            <a href="{{ route('pdf.jabatan') }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-lg bg-rose-600 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-rose-500 transition-colors"><svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg> PDF</a>
            <a href="{{ route('excel.jabatan') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-green-600 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-500 transition-colors"><svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Excel</a>
            <button wire:click="openTambah" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">+ Tambah</button>
        </div>
    </div>

    {{-- Search --}}
    <div class="mb-4 flex flex-wrap items-center gap-3">
        <input wire:model.live.debounce="search" type="text" placeholder="Cari jabatan..." class="w-full max-w-xs rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        <div class="flex-1 min-w-0"></div>
        @if ($search)
        <a href="{{ route('jabatan.index') }}" wire:navigate class="inline-flex items-center gap-1.5 rounded-lg bg-red-600 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-red-500 transition-colors"><svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Reset</a>
        @endif
    </div>

    {{-- Modal --}}
    @if ($editId || $tambah)
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="fixed inset-0 bg-gray-900/50" wire:click="closeForm"></div>
        <div class="relative z-10 w-full max-w-md rounded-xl bg-white p-6 shadow-xl mx-4">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">{{ $editId ? 'Edit' : 'Tambah' }} Jabatan</h2>
                <button wire:click="closeForm" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ $editId ? route('jabatan.update', $editId) : route('jabatan.store') }}" class="space-y-4">
                @csrf @if($editId) @method('PUT') @endif
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Jabatan <span class="text-red-500">*</span></label>
                    <input name="nama_jabatan" value="{{ $formNama ?: old('nama_jabatan') }}" required class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    @error('nama_jabatan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Gaji Pokok <span class="text-red-500">*</span></label>
                    <input name="gaji_pokok" type="number" step="0.01" value="{{ $formGaji ?: old('gaji_pokok') }}" required class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    @error('gaji_pokok') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                    <button type="button" wire:click="closeForm" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700">Batal</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-500 cursor-pointer hover:text-gray-700" wire:click="sortBy('id_jabatan')">ID @if($sortField === 'id_jabatan') <span class="text-blue-600">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-500 cursor-pointer hover:text-gray-700" wire:click="sortBy('nama_jabatan')">Nama Jabatan @if($sortField === 'nama_jabatan') <span class="text-blue-600">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif</th>
                    <th class="px-4 py-3 text-right font-semibold text-gray-500 cursor-pointer hover:text-gray-700" wire:click="sortBy('gaji_pokok')">Gaji Pokok @if($sortField === 'gaji_pokok') <span class="text-blue-600">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif</th>
                    <th class="px-4 py-3 text-right font-semibold text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($this->records as $j)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-500">{{ $j->id_jabatan }}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">{{ $j->nama_jabatan }}</td>
                    <td class="px-4 py-3 text-right text-gray-900">Rp {{ number_format($j->gaji_pokok, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('jabatan.index', ['edit' => $j->id_jabatan]) }}" wire:navigate class="inline-flex items-center gap-1 rounded bg-amber-500 px-2.5 py-1 text-xs font-medium text-white hover:bg-amber-600 transition-colors shadow-sm"><svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit</a>
                        <form method="POST" action="{{ route('jabatan.destroy', $j->id_jabatan) }}" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="inline-flex items-center gap-1 rounded bg-red-500 px-2.5 py-1 text-xs font-medium text-white hover:bg-red-600 transition-colors shadow-sm"><svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg> Hapus</button></form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
        @if ($this->records->hasPages())
        <div class="border-t border-gray-200 px-4 py-3">{{ $this->records->links() }}</div>
        @endif
    </div>
</div>
