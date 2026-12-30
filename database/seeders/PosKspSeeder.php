<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PosKspSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('posksp_db') as $slug => $halaman) {
            $contoh = config("posksp_halaman.$slug");
            $i = 0;

            foreach ($halaman['tabel'] as $nama => $tabel) {
                $baris = $contoh['daftar'] ? array_map(fn ($v) => [$v], $contoh['daftar']) : ($contoh['tabel'][$i]['baris'] ?? []);
                $i++;

                // Lewati tabel yang sudah berisi, supaya data Anda tidak dobel
                if (DB::table($nama)->exists()) {
                    continue;
                }

                foreach ($baris as $b) {
                    if ($nama === 'ksp_stok') {
                        array_unshift($b, 'BANDUNG 1');
                    }

                    $data = ['created_at' => now(), 'updated_at' => now()];
                    $n = 0;
                    foreach ($tabel['kolom'] as $kolom => [$label, $jenis]) {
                        $v = $b[$n++] ?? '';
                        $data[$kolom] = $jenis === 'angka' ? (float) str_replace(',', '', $v) : ($v === '' ? null : $v);
                    }
                    DB::table($nama)->insert($data);
                }
            }
        }
    }
}
