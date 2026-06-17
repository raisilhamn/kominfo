<?php

namespace App\Http\Controllers\Web;

use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class JabatanController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:100',
            'gaji_pokok' => 'required|numeric|min:0',
        ]);
        Jabatan::create($validated);
        return redirect()->route('jabatan.index')->with('success', 'Jabatan created.');
    }

    public function update(Request $request, Jabatan $jabatan)
    {
        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:100',
            'gaji_pokok' => 'required|numeric|min:0',
        ]);
        $jabatan->update($validated);
        return redirect()->route('jabatan.index')->with('success', 'Jabatan updated.');
    }

    public function destroy(Jabatan $jabatan)
    {
        $jabatan->delete();
        return redirect()->route('jabatan.index')->with('success', 'Jabatan deleted.');
    }
}
