<?php

namespace App\Livewire\Jabatan;

use App\Models\Jabatan;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Data Jabatan')]
class Index extends Component
{
    use WithPagination;

    #[Url(as: 'edit')]
    public ?int $editId = null;

    #[Url(as: 'tambah')]
    public ?int $tambah = null;

    public string $formNama = '';
    public ?float $formGaji = null;
    public string $sortField = 'id_jabatan';
    public string $sortDirection = 'asc';

    #[Url(as: 'q')]
    public string $search = '';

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
            $j = Jabatan::find($this->editId);
            if ($j) {
                $this->formNama = $j->nama_jabatan;
                $this->formGaji = $j->gaji_pokok;
            }
        }
    }

    public function openTambah(): void
    {
        $this->editId = null;
        $this->formNama = '';
        $this->formGaji = null;
        $this->tambah = 1;
    }

    public function closeForm(): void
    {
        $this->editId = null;
        $this->tambah = null;
        $this->formNama = '';
        $this->formGaji = null;
    }

    #[Computed]
    public function records()
    {
        $q = Jabatan::query();
        if ($this->search) {
            $q->where('nama_jabatan', 'ilike', "%{$this->search}%");
        }
        return $q->orderBy($this->sortField, $this->sortDirection)->paginate(10);
    }

    public function render()
    {
        if ($this->editId) $this->loadEdit();
        return view('livewire.jabatan.index')
            ->layout('layouts.app');
    }
}
