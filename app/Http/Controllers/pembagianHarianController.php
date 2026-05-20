<?php

namespace App\Http\Controllers;

use Database\Seeders\mbak_setor;
use Illuminate\Http\Request;

class pembagianHarianCOntroller extends Controller
{
    public function mbak()
    {
        $shift1 = mbak_setor::where('shift', 1)->get();
        $shift2 = mbak_setor::where('shift', 2)->get();

        return view('packing.index', compact('shift1', 'shift2'));
    }

    public function mbak_setor(Request $request)
    {
         // SHIFT 1
        $shift1All = Mbk::where('shift', 1)->get();
        $shift1Qc = $shift1All->where('role', 'qc');
        $shift1Produksi = $shift1All->where('role', 'produksi');

        $shift1QcCount = $shift1Qc->count();
        $shift1ProdCount = $shift1Produksi->count();

        $setorPerOrangShift1 = 11; // FIX dari kamu

        // SHIFT 2
        $shift2All = Mbk::where('shift', 2)->get();
        $shift2Qc = $shift2All->where('role', 'qc');
        $shift2Produksi = $shift2All->where('role', 'produksi');

        $shift2QcCount = $shift2Qc->count();
        $shift2ProdCount = $shift2Produksi->count();

        $setorPerOrangShift2 = 11; // FIX juga

        return response()->json([
            'shift1' => [
                'total_orang' => $shift1All->count(),
                'qc' => $shift1QcCount,
                'produksi' => $shift1ProdCount,
                'setor_per_orang' => $setorPerOrangShift1,
                'total_setor_produksi' => $shift1ProdCount * $setorPerOrangShift1,
            ],

            'shift2' => [
                'total_orang' => $shift2All->count(),
                'qc' => $shift2QcCount,
                'produksi' => $shift2ProdCount,
                'setor_per_orang' => $setorPerOrangShift2,
                'total_setor_produksi' => $shift2ProdCount * $setorPerOrangShift2,
            ]
        ]);
    }
}
