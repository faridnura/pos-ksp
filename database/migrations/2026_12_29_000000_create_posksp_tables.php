<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (config('posksp_db') as $halaman) {
            foreach ($halaman['tabel'] as $nama => $tabel) {
                Schema::create($nama, function (Blueprint $t) use ($tabel) {
                    $t->id();
                    foreach ($tabel['kolom'] as $kolom => [$label, $jenis]) {
                        match ($jenis) {
                            'angka' => $t->decimal($kolom, 18, 2)->default(0),
                            'tanggal' => $t->date($kolom)->nullable(),
                            default => $t->string($kolom)->nullable(),
                        };
                    }
                    $t->timestamps();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (config('posksp_db') as $halaman) {
            foreach (array_keys($halaman['tabel']) as $nama) {
                Schema::dropIfExists($nama);
            }
        }
    }
};
