<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

$jenisSah = array_keys(config('posksp_transaksi'));

Route::get('/{jenis}', function (string $jenis) {
    return view('posksp.transaksi-menu', [
        'jenis' => $jenis,
        'menu' => config("posksp_transaksi.$jenis"),
        'data' => DB::table('ksp_transaksi')->where('jenis', $jenis)->orderByDesc('tanggal')->orderByDesc('id')->get(),
    ]);
})->whereIn('jenis', $jenisSah);

Route::post('/transaksi-data/{jenis}', function (Request $request, string $jenis) {
    $d = $request->validate([
        'tanggal' => 'required|date',
        'pihak' => 'required|string|max:255',
        'keterangan' => 'required|string|max:255',
        'varian' => 'nullable|string|max:255',
        'qty' => 'nullable|numeric|between:-999999999,999999999',
        'nilai' => 'nullable|numeric|between:-999999999999,999999999999',
    ]);
    $d['qty'] ??= 0;
    $d['nilai'] ??= 0;
    DB::table('ksp_transaksi')->insert($d + ['jenis' => $jenis, 'created_at' => now(), 'updated_at' => now()]);

    return back()->with('pesan', 'Data tersimpan.');
})->whereIn('jenis', $jenisSah);

Route::delete('/transaksi-data/{jenis}/{id}', function (string $jenis, int $id) {
    DB::table('ksp_transaksi')->where('jenis', $jenis)->where('id', $id)->delete();

    return back()->with('pesan', 'Data dihapus.');
})->whereIn('jenis', $jenisSah)->whereNumber('id');
