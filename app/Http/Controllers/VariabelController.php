<?php

namespace App\Http\Controllers;

use App\Models\Variabel;
use Illuminate\Http\Request;

class VariabelController extends Controller
{
    public function index()
    {
        $variabel = Variabel::all();
        $totalBobot = $variabel->sum('bobot');

        return view('variabel.index', compact('variabel', 'totalBobot'));
    }


    public function create()
    {
        return view('variabel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:variabel,kode',
            'nama_kriteria' => 'required',
            'bobot' => 'required|numeric|min:0|max:1',
        ]);

        Variabel::create($request->all());

        return redirect()->route('variabel.index')
            ->with('success', 'Variabel berhasil ditambahkan');
    }

    public function edit($id)
    {
        $variabel = Variabel::findOrFail($id);
        return view('variabel.edit', compact('variabel'));
    }

   public function update(Request $request, $id)
    {
        $variabel = Variabel::findOrFail($id);

        $request->validate([
            'kode' => 'required|unique:variabel,kode,' . $variabel->id,
            'nama_kriteria' => 'required',
            'bobot' => 'required|numeric|min:0|max:1',
        ]);

        $variabel->update($request->all());

        return redirect()->route('variabel.index')
            ->with('success', 'Variabel berhasil diperbarui');
    }

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function destroy($id)
    {
        $variabel = Variabel::findOrFail($id);
        $variabel->delete();

        return redirect()->route('variabel.index')
            ->with('success', 'Variabel berhasil dihapus');
    }


}