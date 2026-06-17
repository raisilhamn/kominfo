<?php

namespace App\Livewire\Pegawai;

use App\Models\Jabatan;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Data Pegawai')]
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

    public string $formNama = '';
    public string $formGelar = 'S1';
    public ?int $formIdJabatan = null;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'g')]
    public string $filterGelar = '';

    #[Url(as: 'j')]
    public ?int $filterJabatan = null;

    public string $sortField = 'gelar';
    public string $sortDirection = 'asc';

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
            $p = Pegawai::find($this->editId);
            if ($p) {
                $this->formNama = $p->nama;
                $this->formGelar = $p->gelar;
                $this->formIdJabatan = $p->id_jabatan;
            }
        }
    }

    public function openTambah(): void
    {
        $this->editId = null;
        $this->formNama = '';
        $this->formGelar = 'S1';
        $this->formIdJabatan = null;
        $this->tambah = 1;
    }

    public function closeForm(): void
    {
        $this->editId = null;
        $this->tambah = null;
        $this->formNama = '';
        $this->formGelar = 'S1';
        $this->formIdJabatan = null;
    }

    #[Computed]
    public function records()
    {
        $q = Pegawai::with('jabatan');

        if ($this->sortField === 'gelar') {
            $q->orderByRaw("CASE gelar WHEN 'SMA' THEN 1 WHEN 'D3' THEN 2 WHEN 'S1' THEN 3 WHEN 'S2' THEN 4 END " . ($this->sortDirection === 'desc' ? 'DESC' : 'ASC'));
        } else {
            $q->orderBy($this->sortField, $this->sortDirection);
        }

        if ($this->search) {
            $q->where(function ($q) {
                $q->where('nama', 'ilike', "%{$this->search}%")
                  ->orWhere('gelar', 'ilike', "%{$this->search}%");
            });
        }
        if ($this->filterGelar) {
            $q->where('gelar', $this->filterGelar);
        }
        if ($this->filterJabatan) {
            $q->where('id_jabatan', $this->filterJabatan);
        }
        if (!Auth::user()->hasRole('admin')) {
            $q->where('user_id', Auth::id());
        }

        return $q->paginate(10);
    }

    #[Computed]
    public function jabatanList()
    {
        return Jabatan::all();
    }

    public function render()
    {
        if ($this->editId) $this->loadEdit();
        return view('livewire.pegawai.index')
            ->layout('layouts.app');
    }
}
