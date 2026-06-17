<?php

namespace App\Http\Controllers\Web;

use App\Models\Jabatan;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PegawaiController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'gelar' => 'required|in:SMA,D3,S1,S2',
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
        ]);
        Pegawai::create($validated);
        return redirect()->route('pegawai.index')->with('success', 'Pegawai created.');
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'gelar' => 'required|in:SMA,D3,S1,S2',
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
        ]);
        $pegawai->update($validated);
        return redirect()->route('pegawai.index')->with('success', 'Pegawai updated.');
    }

    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Pegawai deleted.');
    }
}
