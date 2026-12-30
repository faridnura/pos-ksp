<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class Stok
{
    // Barang yang habis atau sudah di batas minimum, per warehouse
    public static function menipis()
    {
        return DB::table('ksp_stok as s')->join('ksp_barang as b', 'b.kode', '=', 's.kode')
            ->groupBy('s.warehouse', 's.kode', 'b.nama', 'b.stok_minimum')
            ->havingRaw('sum(s.stok) <= b.stok_minimum')
            ->selectRaw('s.warehouse, s.kode, b.nama, b.stok_minimum, sum(s.stok) as stok')
            ->orderBy('b.nama')->get();
    }

    // Buat draf PO untuk barang menipis yang belum punya PO berjalan
    public static function buatDrafPo(): void
    {
        foreach (self::menipis() as $m) {
            $kunci = ['warehouse' => $m->warehouse, 'kode' => $m->kode];
            if (DB::table('ksp_po')->where($kunci)->where(fn ($q) => $q->whereIn('status', ['Draf', 'Disetujui'])
                // PO yang dibatalkan tidak langsung dibuat lagi di hari yang sama
                ->orWhere(fn ($q) => $q->where('status', 'Batal')->where('updated_at', '>=', now()->startOfDay())))->exists()) {
                continue;
            }
            $butuh = (float) DB::table('ksp_ro')->where('warehouse', $m->warehouse)->where('kode_barang', $m->kode)->where('status', 'Open')->sum('qty');
            // Suplier terakhir yang mengirim barang ini; kosong jika belum pernah
            $suplier = DB::table('ksp_transaksi')->where('jenis', 'persediaan-penerimaan-barang')
                ->where('keterangan', $m->nama.' di '.$m->warehouse)->orderByDesc('id')->value('pihak');
            DB::table('ksp_po')->insert($kunci + [
                'nama' => $m->nama, 'suplier' => $suplier,
                'qty' => max(1, $m->stok_minimum * 2 - $m->stok, $butuh - $m->stok),
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }
}
