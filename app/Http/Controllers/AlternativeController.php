<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use Illuminate\Http\Request;

class AlternativeController extends Controller
{
   public function index(Request $request)
    {
        $tahunAktif = $request->get('tahun');

        $alternatives = Alternative::when($tahunAktif, function ($query) use ($tahunAktif) {
                $query->where('tahun', $tahunAktif);
            })
            ->paginate(10);

        return view('alternatives.index', compact(
            'alternatives',
            'tahunAktif'
        ));
    }

    public function create()
    {
        return view('alternatives.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_peneliti' => 'required',
            'judul' => 'required',
            'tahun' => 'required|integer',
            'bidang' => 'required',
        ]);

        Alternative::create($data);

        return redirect()->route('alternatives.index')
            ->with('success', 'Alternatif berhasil ditambahkan');
    }

    public function edit($id)
    {
        $alternative = Alternative::findOrFail($id);
        return view('alternatives.edit', compact('alternative'));
    }

    public function update(Request $request, Alternative $alternative)
    {
        $alternative->update($request->all());

        return redirect()->route('alternatives.show', $alternative->id)
            ->with('success', 'Alternatif berhasil diperbarui');
    }

    public function destroy($id)
    {
        Alternative::findOrFail($id)->delete();

        return redirect()->route('alternatives.index')
            ->with('success', 'Data berhasil dihapus');
    }

    public function show(Alternative $alternative)
    {
        return view('alternatives.show', compact('alternative'));
    }

}