<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function showCalculator()
    {
        return view('calculator');
    }

    public function calculate(Request $request)
    {
        $sisa_bal_pedas    = $request->sisa_bal_pedas;
        $sisa_bal_asin     = $request->sisa_bal_asin;
        $sisa_karung_pedas      = $request->sisa_karung_pedas;
        $sisa_karung_asin       = $request->sisa_karung_asin;
        $jumlah_krecek     = $request->jumlah_krecek;
        $total_bal = $jumlah_krecek * 3.4;

        $asin_awal = $sisa_karung_asin +
            ($sisa_bal_asin * 9.2 / 9.6);

        $pedas_awal = $sisa_karung_pedas +
            ($sisa_bal_pedas * 10.676 / 9.6);

        $buat_asin =($pedas_awal+ ($total_bal * 10.676 / 9.6)- (2 * $asin_awal))/((2 * 9.2 / 9.6)+ (10.676 / 9.6));
        $buat_asin = round($buat_asin);
        $buat_pedas = round($total_bal - $buat_asin);
        

        return view('calculator', compact(
            'jumlah_krecek',
            'total_bal',
            'buat_asin',
            'buat_pedas',
            'sisa_bal_pedas',
            'sisa_bal_asin',
            'sisa_karung_pedas',
            'sisa_karung_asin'
            ));
    }
}
