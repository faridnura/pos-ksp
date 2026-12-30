<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Sales
{
    public static function aktif(): bool
    {
        return Auth::user()?->role === 'sales';
    }

    // Customer yang boleh dilihat: sales hanya miliknya
    public static function customer()
    {
        return DB::table('ksp_customer')->when(self::aktif(), fn ($q) => $q->where('sales_id', Auth::id()));
    }

    public static function semuaVarian(): array
    {
        return DB::table('ksp_barang')->whereNotNull('varian')->where('varian', '!=', '')->distinct()->orderBy('varian')->pluck('varian')->all();
    }

    // Varian yang boleh dijual ke satu toko
    public static function varianToko(string $kode): array
    {
        $toko = DB::table('ksp_customer_varian')->where('kode_customer', $kode)->pluck('varian')->all() ?: self::semuaVarian();
        if (! self::aktif()) {
            return $toko;
        }
        $milik = DB::table('ksp_sales_akses')->where('user_id', Auth::id())->where('tipe', 'varian')->pluck('nilai')->all();

        return array_values(array_intersect($toko, $milik));
    }
}
