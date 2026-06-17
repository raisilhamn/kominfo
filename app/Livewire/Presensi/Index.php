<?php

namespace App\Livewire\Presensi;

use App\Models\Pegawai;
use App\Models\Presensi;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Data Presensi')]
class Index extends Component
{
    use WithPagination;

    #[Url(as: 'edit')]
    public ?int $editId = null;

    public ?int $hapusId = null;

    public function confirmHapus(int $id): void
    {
        $this->hapusId = $id;
    }

    public function batalHapus(): void
    {
        $this->hapusId = null;
    }

    #[Url(as: 'tambah')]
    public ?int $tambah = null;

    public ?int $formPegawai = null;
    public string $formTanggal = '';
    public string $formStatus = 'hadir';
    public string $formMasuk = '';
    public string $formKeluar = '';
    public string $formMasukNormal = '09:00';
    public string $formKeluarNormal = '17:00';

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 's')]
    public string $filterStatus = '';

    #[Url(as: 'p')]
    public ?int $filterPegawai = null;

    #[Url(as: 'd')]
    public string $filterDate = '';

    public string $sortField = 'tanggal';
    public string $sortDirection = 'desc';

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function loadEdit(): void
    {
        if ($this->editId) {
            $pr = Presensi::find($this->editId);
            if ($pr) {
                $this->formPegawai = $pr->id_pegawai;
                $this->formTanggal = $pr->tanggal->format('Y-m-d');
                $this->formStatus = $pr->status_hadir;
                $this->formMasuk = $pr->jam_masuk?->format('H:i') ?? '';
                $this->formKeluar = $pr->jam_keluar?->format('H:i') ?? '';
                $this->formMasukNormal = $pr->jam_masuk_normal?->format('H:i') ?? '09:00';
                $this->formKeluarNormal = $pr->jam_keluar_normal?->format('H:i') ?? '17:00';
            }
        }
    }

    public function openTambah(): void
    {
        $this->editId = null;
        $this->formPegawai = null;
        $this->formTanggal = now()->format('Y-m-d');
        $this->formStatus = 'hadir';
        $this->formMasuk = '';
        $this->formKeluar = '';
        $this->formMasukNormal = '09:00';
        $this->formKeluarNormal = '17:00';
        $this->tambah = 1;
    }

    public function closeForm(): void
    {
        $this->editId = null;
        $this->tambah = null;
    }

    #[Computed]
    public function records()
    {
        $q = Presensi::with('pegawai.jabatan');

        if ($this->search) {
            $q->whereHas('pegawai', fn ($q) => $q->where('nama', 'ilike', "%{$this->search}%"));
        }
        if ($this->filterStatus) {
            $q->where('status_hadir', $this->filterStatus);
        }
        if ($this->filterPegawai) {
            $q->where('id_pegawai', $this->filterPegawai);
        }
        if ($this->filterDate) {
            $q->whereDate('tanggal', $this->filterDate);
        }
        if (!Auth::user()->hasRole('admin')) {
            $q->whereHas('pegawai', fn ($q) => $q->where('user_id', Auth::id()));
        }

        return $q->orderBy($this->sortField, $this->sortDirection)->paginate(15);
    }

    #[Computed]
    public function pegawaiList()
    {
        $q = Pegawai::with('jabatan');
        if (!Auth::user()->hasRole('admin')) {
            $q->where('user_id', Auth::id());
        }
        return $q->get();
    }

    public function render()
    {
        if ($this->editId) $this->loadEdit();
        return view('livewire.presensi.index')
            ->layout('layouts.app');
    }
}
