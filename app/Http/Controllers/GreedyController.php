<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GreedyController extends Controller
{
    public function index()
    {
        return view('greedy.index');
    }

    private function greedy($titik, $jarak, $awal, $akhir, $mode)
    {
        $dikunjungi = [];
        $rute = [$awal];
        $total = 0;
        $current = $awal;

        while ($current !== $akhir) {
            $dikunjungi[] = $current;

            $nilai = ($mode === 'min') ? INF : -INF;
            $next = null;

            foreach ($titik as $t) {
                if (!in_array($t, $dikunjungi) && isset($jarak["$current-$t"])) {
                    if (
                        ($mode === 'min' && $jarak["$current-$t"] < $nilai) ||
                        ($mode === 'max' && $jarak["$current-$t"] > $nilai)
                    ) {
                        $nilai = $jarak["$current-$t"];
                        $next = $t;
                    }
                }
            }

            if ($next === null) {
                break;
            }

            $total += $nilai;
            $current = $next;
            $rute[] = $current;
        }

        return [
            'rute' => $rute,
            'total' => $total
        ];
    }

    public function hitung(Request $request)
    {
        $titik = $request->titik;
        $jarak = $request->jarak;
        $awal  = $request->awal;
        $akhir = $request->akhir;

        // validasi titik hanya boleh huruf
        foreach ($titik as $t) {
            if (!preg_match('/^[A-Z]$/', $t)) {
                return response()->json([
                    'error' => 'Nama titik hanya boleh 1 huruf A–Z.'
                ], 400);
            }
        }

        // validasi input titik awal dan akhir
        if ($awal === $akhir) {
            return response()->json([
                'error' => 'Titik awal dan titik akhir tidak boleh sama.'
            ], 400);
        }

        // Validasi jarak tidak boleh 0
        foreach ($jarak as $nilai) {
            if ($nilai <= 0) {
                return response()->json([
                    'error' => 'Semua jarak harus lebih dari 0.'
                ], 400);
            }
        }

        // proses greedy
        $hasilMin = $this->greedy($titik, $jarak, $awal, $akhir, 'min');
        $hasilMax = $this->greedy($titik, $jarak, $awal, $akhir, 'max');

        if ($hasilMin['total'] <= $hasilMax['total']) {
            $terdekat = $hasilMin;
            $terjauh  = $hasilMax;
        } else {
            $terdekat = $hasilMax;
            $terjauh  = $hasilMin;
        }

        return response()->json([
            'terdekat' => $terdekat,
            'terjauh'  => $terjauh
        ]);
    }
}
