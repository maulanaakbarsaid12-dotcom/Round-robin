<?php

namespace App\Http\Controllers;

use App\Models\Simulasi;
use App\Services\RoundRobinService;
use Illuminate\Http\Request;

class RoundRobinController extends Controller
{
    public function index()
    {
        return view('round-robin', [
            'riwayat' => Simulasi::latest()->take(10)->get(),
        ]);
    }

    public function hitung(Request $request, RoundRobinService $service)
    {
        $data = $request->validate([
            'quantum' => 'required|integer|min:1|max:100',
            'proses' => 'required|array|min:1|max:15',
            'proses.*.nama' => 'required|string|max:20',
            'proses.*.at' => 'required|integer|min:0|max:1000',
            'proses.*.bt' => 'required|integer|min:1|max:200',
        ]);

        $proses = collect($data['proses'])->map(fn ($p) => [
            'nama' => $p['nama'],
            'at' => (int) $p['at'],
            'bt' => (int) $p['bt'],
        ])->values()->all();

        $hasil = $service->hitung($proses, (int) $data['quantum']);

        $simulasi = Simulasi::create([
            'quantum' => (int) $data['quantum'],
            'proses' => $proses,
            'hasil' => $hasil,
            'rata_tat' => $hasil['rata_tat'],
            'rata_wt' => $hasil['rata_wt'],
            'total_waktu' => $hasil['total'],
        ]);

        return redirect()->route('simulasi.show', $simulasi);
    }

    public function show(Simulasi $simulasi)
    {
        return view('round-robin', [
            'riwayat' => Simulasi::latest()->take(10)->get(),
            'aktif' => $simulasi,
            'hasil' => $simulasi->hasil,
            'input' => ['quantum' => $simulasi->quantum, 'proses' => $simulasi->proses],
        ]);
    }

    public function destroy(Simulasi $simulasi)
    {
        $simulasi->delete();

        return redirect('/')->with('status', 'Riwayat simulasi dihapus.');
    }

    public function hapusSemua()
    {
        Simulasi::truncate();

        return redirect('/')->with('status', 'Semua riwayat simulasi dihapus.');
    }
}