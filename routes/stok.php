<?php

use App\Support\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/po', function () {
    Stok::buatDrafPo();

    return view('posksp.po', [
        'menipis' => Stok::menipis(),
        'po' => DB::table('ksp_po')->orderByDesc('id')->limit(100)->get(),
        'suplier' => DB::table('ksp_supplier')->orderBy('nama')->pluck('nama'),
    ]);
});

Route::post('/po/{id}', function (Request $r, int $id) {
    $d = $r->validate([
        'aksi' => 'required|in:setujui,batal',
        'qty' => 'required|numeric|gt:0|max:1000000',
        'suplier' => 'nullable|required_if:aksi,setujui|max:255',
    ]);
    DB::table('ksp_po')->where('id', $id)->where('status', 'Draf')->update([
        'status' => $d['aksi'] === 'setujui' ? 'Disetujui' : 'Batal',
        'qty' => $d['qty'], 'suplier' => $d['suplier'] ?? null, 'updated_at' => now(),
    ]);

    return back()->with('pesan', 'PO diperbarui.');
})->whereNumber('id');
