<?php

namespace App\Http\Controllers;

use App\Models\AlatMedis;
use Illuminate\Http\Request;

class AlatMedisController extends Controller
{
    public function index()
    {
        return response()->json(AlatMedis::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'tahun' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'kondisi' => 'required|string|max:255',
        ]);

        $data = AlatMedis::create($request->all());
        return response()->json($data, 201);
    }

    public function show($id)
    {
        return response()->json(AlatMedis::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'tahun' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'kondisi' => 'required|string|max:255',
        ]);

        $alat = AlatMedis::findOrFail($id);
        $alat->update($request->all());
        return response()->json($alat);
    }

    public function destroy($id)
    {
        AlatMedis::destroy($id);
        return response()->json(['message' => 'Data dihapus']);
    }

    // Web methods
    public function webIndex()
    {
        $alatMedis = AlatMedis::all();
        return view('alat-medis.index', compact('alatMedis'));
    }

    public function webCreate()
    {
        return view('alat-medis.create');
    }

    public function webStore(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'tahun' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'kondisi' => 'required|string|max:255',
        ]);

        AlatMedis::create($request->all());

        return redirect()->route('alat-medis.index')->with('success', 'Alat Medis berhasil ditambahkan.');
    }

    public function webEdit($id)
    {
        $alat = AlatMedis::findOrFail($id);
        return view('alat-medis.edit', compact('alat'));
    }

    public function webUpdate(Request $request, $id)
    {
        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'tahun' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'kondisi' => 'required|string|max:255',
        ]);

        $alat = AlatMedis::findOrFail($id);
        $alat->update($request->all());

        return redirect()->route('alat-medis.index')->with('success', 'Alat Medis berhasil diperbarui.');
    }

    public function webDestroy($id)
    {
        AlatMedis::destroy($id);
        return redirect()->route('alat-medis.index')->with('success', 'Alat Medis berhasil dihapus.');
    }
}
