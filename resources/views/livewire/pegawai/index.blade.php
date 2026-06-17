<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Pegawai</h1>
            <p class="text-sm text-gray-500 mt-1">Master data pegawai</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('pdf.pegawai', request()->only(['q', 'g', 'j'])) }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-lg bg-rose-600 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-rose-500 transition-colors"><svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg> PDF</a>
            <a href="{{ route('excel.pegawai', request()->only(['q', 'g', 'j'])) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-green-600 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-500 transition-colors"><svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Excel</a>
            @role('admin')
            <button wire:click="openTambah" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 transition-colors">+ Tambah</button>
            @endrole
        </div>
    </div>

    {{-- Search & Filters --}}
    <div class="mb-4 flex flex-wrap items-center gap-3">
        <input wire:model.live.debounce="search" type="text" placeholder="Cari pegawai..." class="w-full max-w-xs rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
        <select wire:model.live="filterGelar" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            <option value="">Semua Gelar</option>
            <option value="SMA">SMA</option><option value="D3">D3</option><option value="S1">S1</option><option value="S2">S2</option>
        </select>
        <select wire:model.live="filterJabatan" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            <option value="">Semua Jabatan</option>
            @foreach($this->jabatanList as $j)
            <option value="{{ $j->id_jabatan }}">{{ $j->nama_jabatan }}</option>
            @endforeach
        </select>
        <div class="flex-1 min-w-0"></div>
        @if ($search || $filterGelar || $filterJabatan)
        <a href="{{ route('pegawai.index') }}" wire:navigate class="inline-flex items-center gap-1 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-red-700 bg-red-50 border-red-200 hover:bg-red-100 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Reset</a>
        @endif
    </div>

    {{-- Modal --}}
    @if ($editId || $tambah)
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="fixed inset-0 bg-gray-900/50" wire:click="closeForm"></div>
        <div class="relative z-10 w-full max-w-md rounded-xl bg-white p-6 shadow-xl mx-4">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">{{ $editId ? 'Edit' : 'Tambah' }} Pegawai</h2>
                <button wire:click="closeForm" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ $editId ? route('pegawai.update', $editId) : route('pegawai.store') }}" class="space-y-4">
                @csrf
                @if($editId)
                @method('PUT')
                @endif
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama <span class="text-red-500">*</span></label>
                    <input name="nama" value="{{ $formNama ?: old('nama') }}" required class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    @error('nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Gelar <span class="text-red-500">*</span></label>
                    <select name="gelar" required class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">Pilih</option>
                        <option value="SMA" {{ $formGelar == 'SMA' ? 'selected' : '' }}>SMA</option>
                        <option value="D3" {{ $formGelar == 'D3' ? 'selected' : '' }}>D3</option>
                        <option value="S1" {{ $formGelar == 'S1' ? 'selected' : '' }}>S1</option>
                        <option value="S2" {{ $formGelar == 'S2' ? 'selected' : '' }}>S2</option>
                    </select>
                    @error('gelar') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Jabatan <span class="text-red-500">*</span></label>
                    <select name="id_jabatan" required class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">Pilih</option>
                        @foreach($this->jabatanList as $j)
                        <option value="{{ $j->id_jabatan }}" {{ $formIdJabatan == $j->id_jabatan ? 'selected' : '' }}>{{ $j->nama_jabatan }}</option>
                        @endforeach
                    </select>
                    @error('id_jabatan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 transition-colors">Simpan</button>
                    <button type="button" wire:click="closeForm" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">Batal</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- Table --}}
    <div class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 cursor-pointer hover:text-gray-700" wire:click="sortBy('nama')">
                        Nama @if($sortField === 'nama')<span class="text-blue-600 ml-1">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>@endif
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 cursor-pointer hover:text-gray-700" wire:click="sortBy('gelar')">
                        Gelar @if($sortField === 'gelar')<span class="text-blue-600 ml-1">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>@endif
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Jabatan</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($this->records as $p)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 text-sm text-gray-500">{{ $p->id_pegawai }}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $p->nama }}</td>
                    <td class="px-4 py-3"><span class="inline-flex items-center rounded-full bg-blue-100 text-blue-800 px-2.5 py-0.5 text-xs font-medium">{{ $p->gelar }}</span></td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $p->jabatan->nama_jabatan ?? '-' }}</td>
                    <td class="px-4 py-3 text-right text-sm">
                        <a href="{{ route('pegawai.index', ['edit' => $p->id_pegawai]) }}" wire:navigate class="inline-flex items-center gap-1 rounded bg-amber-500 px-2.5 py-1 text-xs font-medium text-white hover:bg-amber-600 transition-colors shadow-sm"><svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit</a>
                        <button wire:click="confirmHapus({{ $p->id_pegawai }})"
                                class="inline-flex items-center gap-1 rounded bg-red-500 px-2.5 py-1 text-xs font-medium text-white hover:bg-red-600 transition-colors shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg> Hapus
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-12 text-center text-sm text-gray-500">Tidak ada data pegawai</td></tr>
                @endforelse
            </tbody>
        </table>
        @if ($this->records->hasPages())
        <div class="border-t border-gray-200 px-4 py-3">{{ $this->records->links() }}</div>
        @endif
    </div>

    {{-- Hapus Modal --}}
    @if ($hapusId)
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="fixed inset-0 bg-gray-900/50" wire:click="batalHapus"></div>
        <div class="relative z-10 w-full max-w-sm rounded-xl bg-white p-6 shadow-xl mx-4 text-center">
            <div class="mx-auto flex items-center justify-center w-12 h-12 rounded-full bg-red-100 mb-4">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Konfirmasi Hapus</h3>
            <p class="text-sm text-gray-500 mb-6">Apakah Anda yakin ingin menghapus data ini?</p>
            <div class="flex items-center justify-center gap-3">
                <form method="POST" action="{{ route('pegawai.destroy', $hapusId) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-lg bg-red-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition-colors">Ya, Hapus</button>
                </form>
                <button wire:click="batalHapus" class="rounded-lg border border-gray-300 bg-white px-6 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">Batal</button>
            </div>
        </div>
    </div>
    @endif
</div>
