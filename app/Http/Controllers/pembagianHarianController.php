<?php

namespace App\Http\Controllers;

use App\Models\mbakSetor;
use Illuminate\Http\Request;

class pembagianHarianCOntroller extends Controller
{
    public function mbak()
    {
        $shift1 = mbakSetor::where('shift', 1)->get();
        $shift2 = mbakSetor::where('shift', 2)->get();

        return view('pembagianHarian', compact('shift1', 'shift2'));
    }

    public function mbak_setor1(Request $request)
    {
        $stokAsin = $request->stokAsin;
        $stokPedas = $request->stokPedas;
        $stokBawang = $request->stokBawang;
        $stokDaunJeruk = $request->stokDaunJeruk;
        $stokMiGoreng = $request->stokMiGoreng;

        // INPUT
        $targetBawang     = (int) $request->setorBawang;
        $targetDaunJeruk  = (int) $request->setorDaunJeruk;
        $targetMiGoreng   = (int) $request->setorMiGoreng;
        $targetAsin       = (int) $request->setorAsin;
        $targetPedas      = (int) $request->setorPedas;

        $bawang = min($targetBawang, $stokBawang);
        $daunJeruk = min($targetDaunJeruk, $stokDaunJeruk);
        $miGoreng = min($targetMiGoreng, $stokMiGoreng);
        $asin = min($targetAsin, $stokAsin);
        $pedas = min($targetPedas, $stokPedas);

        // SHIFT 1
        $shift1Produksi = mbakSetor::where('shift', 1)
            ->where('role', 'produksi')
            ->count();

        // SHIFT 2
        $shift2Produksi = mbakSetor::where('shift', 2)
            ->where('role', 'produksi')
            ->count();

        $totalProduksi = $shift1Produksi + $shift2Produksi;

        // Maks setor
        $maksSetorPerOrang = 11;
        $totalKapasitas = $totalProduksi * $maksSetorPerOrang;

        // Total rasa baru
        $totalRasaBaru =
            $targetBawang +
            $targetDaunJeruk +
            $targetMiGoreng;

        // Sisa kapasitas untuk asin + pedas
        $sisaKapasitas = max(0,$totalKapasitas - $totalRasaBaru);

        // Rasio 1 : 2
        $asin = floor($sisaKapasitas / 3);
        $pedas = $sisaKapasitas - $asin;

        return response()->json([
            'total_produksi' => $totalProduksi,
            'kapasitas_total' => $totalKapasitas,

            'hasil_produksi' => [
                'asin' => $asin,
                'pedas' => $pedas,
                'bawang' => $targetBawang,
                'daun_jeruk' => $targetDaunJeruk,
                'mi_goreng' => $targetMiGoreng,
            ],

            'total_setor' =>
            $asin +
                $pedas +
                $targetBawang +
                $targetDaunJeruk +
                $targetMiGoreng,
        ]);
    }

    public function mbak_setor(Request $request){
        $stokAwal = [
            'asin' => $request->stokAsin,
            'pedas' => $request->stokPedas,
            'bawang' => $request->stokBawang,
            'daun_jeruk' => $request->stokDaunJeruk,
            'mi_goreng' => $request->stokMiGoreng,
        ];
        $totalAsinDiproduksi = 0;
        $totalPedasDiproduksi = 0;
        $totalBawangDiproduksi = 0;
        $totalPdjDiproduksi = 0;
        $totalMgDiproduksi = 0;
        $targetBawang = (int) $request->setorBawang;
        $targetPdj = (int) $request->setorDaunJeruk;
        $targetMg = (int) $request->setorMiGoreng;
        $shift1 = mbakSetor::where('shift', 1)->get();
        $shift2 = mbakSetor::where('shift', 2)->get();

        $shift1QcIds = $shift1
            ->shuffle()
            ->take(6)
            ->pluck('id')
            ->toArray();

        $shift2QcIds = $shift2
            ->shuffle()
            ->take(4)
            ->pluck('id')
            ->toArray();
        $jumlahProduksi =
            count($shift1) -
            count($shift1QcIds) +
            count($shift2) -
            count($shift2QcIds);
        $kapasitasTotal = $jumlahProduksi * 11;
        
        $totalRasaBaru =
            $targetBawang +
            $targetPdj +
            $targetMg;

        $sisaKapasitas =
            max(0, $kapasitasTotal - $totalRasaBaru);
        $stokAsin = $stokAwal['asin'];
        $stokPedas = $stokAwal['pedas'];
        $totalAkhirAsinPedas =
            $stokAsin +
            $stokPedas +
            $sisaKapasitas;
        // rasio akhir 1 : 2
        $targetAsinAkhir = floor($totalAkhirAsinPedas / 3);
        $targetPedasAkhir = $totalAkhirAsinPedas - $targetAsinAkhir;

        // kebutuhan produksi
        $asinTarget =
            max(0, $targetAsinAkhir - $stokAsin);

        $pedasTarget =
            max(0, $targetPedasAkhir - $stokPedas);
        $pembagianShift1 = [];
        $pembagianShift2 = [];

        /*
    |--------------------------------------------------------------------------
    | SHIFT 2
    | Prioritas rasa baru
    |--------------------------------------------------------------------------
    */

        foreach ($shift2 as $mbk) {
            $isQc = in_array($mbk->id, $shift2QcIds);
            if ($isQc) {

                $pembagianShift2[] = [
                    'nama' => $mbk->nama_mbak,
                    'role' => 'QC',
                    'pedas' => 0,
                    'asin' => 0,
                    'bawang' => 0,
                    'daun_jeruk' => 0,
                    'mi_goreng' => 0,
                    'total' => 0,
                ];

                continue;
            }
            $sisaOrang = 11;

            $br = 0;
            $pdj = 0;
            $mg = 0;
            $pedas = 0;
            $asin = 0;

            while ($sisaOrang > 0 && $targetBawang > 0) {
                $br++;
                $targetBawang--;
                $sisaOrang--;
            }

            while ($sisaOrang > 0 && $targetPdj > 0) {
                $pdj++;
                $targetPdj--;
                $sisaOrang--;
            }

            while ($sisaOrang > 0 && $targetMg > 0) {
                $mg++;
                $targetMg--;
                $sisaOrang--;
            }

            while ($sisaOrang > 0 && $pedasTarget > 0) {
                $pedas++;
                $pedasTarget--;
                $sisaOrang--;
            }

            while ($sisaOrang > 0 && $asinTarget > 0) {
                $asin++;
                $asinTarget--;
                $sisaOrang--;
            }

            $pembagianShift2[] = [
                'nama' => $mbk->nama_mbak,
                'role' => $isQc ? 'QC' : 'PRODUKSI',
                'pedas' => $pedas,
                'asin' => $asin,
                'bawang' => $br,
                'daun_jeruk' => $pdj,
                'mi_goreng' => $mg,
                'total' => $pedas + $asin + $br + $pdj + $mg,
            ];
        }

        /*
    |--------------------------------------------------------------------------
    | SHIFT 1
    | Fokus pedas dan asin
    |--------------------------------------------------------------------------
    */

        foreach ($shift1 as $mbk) {
            $isQc = in_array($mbk->id, $shift1QcIds);

            if ($isQc) {

                $pembagianShift1[] = [
                    'nama' => $mbk->nama_mbak,
                    'role' => 'QC',
                    'pedas' => 0,
                    'asin' => 0,
                    'bawang' => 0,
                    'daun_jeruk' => 0,
                    'mi_goreng' => 0,
                    'total' => 0,
                ];

                continue;
            }
            $sisaOrang = 11;

            $pedas = 0;
            $asin = 0;

            while ($sisaOrang > 0 && $pedasTarget > 0) {
                $pedas++;
                $pedasTarget--;
                $sisaOrang--;
            }

            while ($sisaOrang > 0 && $asinTarget > 0) {
                $asin++;
                $asinTarget--;
                $sisaOrang--;
            }

            $pembagianShift1[] = [
                'nama' => $mbk->nama_mbak,
                'role' => $isQc ? 'QC' : 'PRODUKSI',
                'pedas' => $pedas,
                'asin' => $asin,
                'bawang' => 0,
                'daun_jeruk' => 0,
                'mi_goreng' => 0,
                'total' => $pedas + $asin,
            ];
        }
        foreach ($pembagianShift1 as $row) {
            $totalAsinDiproduksi += $row['asin'];
            $totalPedasDiproduksi += $row['pedas'];
        }

        foreach ($pembagianShift2 as $row) {
            $totalAsinDiproduksi += $row['asin'];
            $totalPedasDiproduksi += $row['pedas'];

            $totalBawangDiproduksi += $row['bawang'];
            $totalPdjDiproduksi += $row['daun_jeruk'];
            $totalMgDiproduksi += $row['mi_goreng'];
        }
        $sisaStok = [
            'asin' => $request->stokAsin + $totalAsinDiproduksi,
            'pedas' => $request->stokPedas + $totalPedasDiproduksi,
            'bawang' => $request->stokBawang + $totalBawangDiproduksi,
            'daun_jeruk' => $request->stokDaunJeruk + $totalPdjDiproduksi,
            'mi_goreng' => $request->stokMiGoreng + $totalMgDiproduksi,
        ];
        return view('pembagianHarian', [
            'kapasitas_total' => $kapasitasTotal,

            'target_awal' => [
                'bawang' => (int) $request->bawang,
                'pdj' => (int) $request->daun_jeruk,
                'mg' => (int) $request->mi_goreng,
            ],
            'shift1' => $pembagianShift1,
            'shift2' => $pembagianShift2,
            'sisaStok' => $sisaStok,
            'totalAsinDiproduksi' => $totalAsinDiproduksi,
            'totalPedasDiproduksi' => $totalPedasDiproduksi,
            'totalBawangDiproduksi' => $totalBawangDiproduksi,
            'totalPdjDiproduksi' => $totalPdjDiproduksi,
            'totalMgDiproduksi' => $totalMgDiproduksi,

            'stokPedas' => $request->stokPedas,
            'stokAsin' => $request->stokAsin,
            'stokBawang' => $request->stokBawang,
            'stokDaunJeruk' => $request->stokDaunJeruk,
            'stokMiGoreng' => $request->stokMiGoreng,
        ]);
    }
}
