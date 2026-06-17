<?php

namespace App\Http\Controllers\Api;

use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class JabatanController extends Controller
{
    public function index()
    {
        return response()->json(Jabatan::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:100',
            'gaji_pokok' => 'required|numeric|min:0',
        ]);
        return response()->json(Jabatan::create($validated), 201);
    }

    public function show(Jabatan $jabatan)
    {
        return response()->json($jabatan);
    }

    public function update(Request $request, Jabatan $jabatan)
    {
        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:100',
            'gaji_pokok' => 'required|numeric|min:0',
        ]);
        $jabatan->update($validated);
        return response()->json($jabatan);
    }

    public function destroy(Jabatan $jabatan)
    {
        $jabatan->delete();
        return response()->json(null, 204);
    }
}
