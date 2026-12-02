<?php

namespace App\Services;

class RoundRobinService
{
    public function hitung(array $proses, int $quantum): array
    {
        usort($proses, fn ($a, $b) => $a['at'] <=> $b['at']);

        $n = count($proses);
        $sisa = array_column($proses, 'bt');
        $ct = [];
        $queue = [];
        $gantt = [];
        $waktu = 0;
        $next = 0;
        $selesai = 0;

        while ($selesai < $n) {
            while ($next < $n && $proses[$next]['at'] <= $waktu) {
                $queue[] = $next++;
            }

            // CPU idle: belum ada proses yang datang
            if (empty($queue)) {
                $mulai = $waktu;
                $waktu = $proses[$next]['at'];
                while ($next < $n && $proses[$next]['at'] <= $waktu) {
                    $queue[] = $next++;
                }
                $gantt[] = [
                    'idx' => null, 'nama' => 'Idle',
                    'mulai' => $mulai, 'selesai' => $waktu,
                    'queue' => array_values($queue),
                ];
                continue;
            }

            $i = array_shift($queue);
            $jalan = min($quantum, $sisa[$i]);
            $mulai = $waktu;
            $waktu += $jalan;
            $sisa[$i] -= $jalan;

            // proses yang datang selama eksekusi masuk antrean lebih dulu
            while ($next < $n && $proses[$next]['at'] <= $waktu) {
                $queue[] = $next++;
            }

            if ($sisa[$i] > 0) {
                $queue[] = $i;
            } else {
                $ct[$i] = $waktu;
                $selesai++;
            }

            $gantt[] = [
                'idx' => $i, 'nama' => $proses[$i]['nama'],
                'mulai' => $mulai, 'selesai' => $waktu,
                'queue' => array_values($queue),
            ];
        }

        $baris = [];
        foreach ($proses as $i => $p) {
            $tat = $ct[$i] - $p['at'];
            $baris[] = [
                'nama' => $p['nama'], 'at' => $p['at'], 'bt' => $p['bt'],
                'ct' => $ct[$i], 'tat' => $tat, 'wt' => $tat - $p['bt'],
            ];
        }

        return [
            'baris' => $baris,
            'gantt' => $gantt,
            'rata_tat' => round(array_sum(array_column($baris, 'tat')) / $n, 2),
            'rata_wt' => round(array_sum(array_column($baris, 'wt')) / $n, 2),
            'total' => $waktu,
        ];
    }
}