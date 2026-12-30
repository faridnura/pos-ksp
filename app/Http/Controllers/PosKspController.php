<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosKspController extends Controller
{
    public function index(string $halaman)
    {
        $h = config("posksp_db.$halaman");
        $data = [];
        foreach (array_keys($h['tabel']) as $nama) {
            $data[$nama] = DB::table($nama)->orderBy('id')->get();
        }

        return view('posksp.database', compact('h', 'data', 'halaman'));
    }

    public function simpan(Request $request, string $halaman, string $tabel, ?int $id = null)
    {
        $kolom = $this->kolom($halaman, $tabel);
        $aturan = [];
        foreach ($kolom as $nama => [$label, $jenis]) {
            $aturan[$nama] = match ($jenis) {
                'angka' => 'nullable|numeric|between:-999999999999,999999999999',
                'tanggal' => 'nullable|date',
                default => 'nullable|string|max:255',
            };
        }
        $aturan[array_key_first($kolom)] = 'required|'.str_replace('nullable|', '', $aturan[array_key_first($kolom)]);

        $data = $request->validate($aturan);
        foreach ($kolom as $nama => [$label, $jenis]) {
            if ($jenis === 'angka') {
                $data[$nama] = $data[$nama] ?? 0;
            }
        }
        $data['updated_at'] = now();

        if ($id) {
            DB::table($tabel)->where('id', $id)->update($data);
        } else {
            DB::table($tabel)->insert($data + ['created_at' => now()]);
        }

        return back()->with('pesan', 'Data tersimpan.');
    }

    public function hapus(string $halaman, string $tabel, int $id)
    {
        $this->kolom($halaman, $tabel);
        DB::table($tabel)->where('id', $id)->delete();

        return back()->with('pesan', 'Data dihapus.');
    }

    // Hanya tabel yang terdaftar di config yang boleh diubah
    private function kolom(string $halaman, string $tabel): array
    {
        return config("posksp_db.$halaman.tabel.$tabel.kolom") ?? abort(404);
    }
}
