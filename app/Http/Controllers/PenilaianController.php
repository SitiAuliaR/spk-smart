<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternative;
use App\Models\Variabel;
use App\Models\Penilaian;

class PenilaianController extends Controller
{

    public function index()
    {
        $alternatives = Alternative::paginate(10);
        $variabels = Variabel::all();
        $penilaians = Penilaian::all();

        $data = [];

        $totalVariabel = $variabels->count();

        foreach ($alternatives as $alt) {
            $jumlahNilai = $penilaians
                ->where('alternative_id', $alt->id)
                ->count();

            // ✅ LOGIKA STATUS YANG BENAR
            if ($totalVariabel > 0 && $jumlahNilai === $totalVariabel) {
                $status = 'sudah';
            } else {
                $status = 'belum';
            }

            $data[] = [
                'alternative' => $alt,
                'status' => $status
            ];
        }

        return view('penilaian.index', compact(
            'data',
            'alternatives',
            'variabels',
            'penilaians'
        ));
    }

    public function store(Request $request)
    {
        // validasi dasar
        $request->validate([
            'alternative_id' => 'required|exists:alternatives,id',
            'nilai' => 'required|array'
        ]);

        $alternativeId = $request->alternative_id;
        $nilaiArray = $request->input('nilai'); // PASTI ARRAY

        foreach ($request->nilai as $variabelId => $nilai) {
        Penilaian::updateOrCreate(
            [
                'alternative_id' => $request->alternative_id,
                'variabel_id' => $variabelId,
            ],
            [
                'nilai' => $nilai,
            ]
        );
    }


        return redirect()->route('penilaian.index')
            ->with('success', 'Penilaian berhasil disimpan');
    }

    public function create($id)
    {
        $alternative = Alternative::findOrFail($id);
        $variabel = Variabel::all();

        $penilaian = Penilaian::where('alternative_id', $id)->first();

        return view('penilaian.create', compact(
            'alternative',
            'variabel',
            'penilaian'
        ));
    }

   public function show($alternative_id)
    {
        $penilaian = Penilaian::where('alternative_id', $alternative_id)->get();

        // JIKA BELUM ADA NILAI
        if ($penilaian->isEmpty()) {
            return redirect()->route('penilaian.create', $alternative_id);
        }

        // JIKA SUDAH ADA NILAI
        return view('penilaian.show', [
            'penilaian' => $penilaian,
            'alternative_id' => $alternative_id
        ]);
    }

}