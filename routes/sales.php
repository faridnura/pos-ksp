<?php

use App\Support\Sales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// ---------- RO ----------
Route::get('/ro', function (Request $r) {
    $q = DB::table('ksp_ro')->when(Sales::aktif(), fn ($q) => $q->where('user_id', Auth::id()));
    foreach (['warehouse', 'varian', 'kode_customer', 'status'] as $f) {
        $q->when($r->query($f), fn ($q, $v) => $q->where($f, $v));
    }
    $customer = Sales::customer()->orderBy('nama')->get();

    return view('posksp.ro', [
        'perVarian' => (clone $q)->selectRaw('varian, sum(qty) total')->groupBy('varian')->get(),
        'data' => $q->orderBy('varian')->orderByDesc('id')->limit(200)->get(),
        'customer' => $customer,
        'warehouse' => DB::table('ksp_warehouse')->orderBy('nama')->pluck('nama'),
        'varian' => Sales::semuaVarian(),
        'barang' => DB::table('ksp_barang')->whereNotNull('varian')->orderBy('nama')->get(['kode', 'nama', 'varian']),
        'boleh' => $customer->mapWithKeys(fn ($c) => [$c->kode => Sales::varianToko($c->kode)]),
    ]);
});

Route::post('/ro', function (Request $r) {
    $d = $r->validate([
        'warehouse' => 'required|exists:ksp_warehouse,nama',
        'kode_customer' => 'required',
        'kode_barang' => 'required|exists:ksp_barang,kode',
        'qty' => 'required|numeric|gt:0|max:1000000',
    ]);
    $c = Sales::customer()->where('kode', $d['kode_customer'])->first();
    abort_unless($c, 403);
    $b = DB::table('ksp_barang')->where('kode', $d['kode_barang'])->first();
    if (! in_array($b->varian, Sales::varianToko($c->kode))) {
        return back()->withErrors(['kode_barang' => 'Varian ini tidak tersedia untuk toko tersebut.']);
    }
    DB::table('ksp_ro')->insert($d + [
        'user_id' => Auth::id(), 'tanggal' => now('Asia/Jakarta')->toDateString(), 'nama_customer' => $c->nama,
        'varian' => $b->varian, 'barang' => $b->nama, 'created_at' => now(), 'updated_at' => now(),
    ]);

    return back()->with('pesan', 'RO tersimpan.');
});

Route::post('/ro-selesai/{id}', function (int $id) {
    DB::table('ksp_ro')->where('id', $id)->update(['status' => 'Selesai', 'updated_at' => now()]);

    return back()->with('pesan', 'RO ditandai selesai.');
});

// ---------- Akun sales dan relasinya (admin) ----------
Route::get('/kelola-sales', function () {
    return view('posksp.kelola-sales', [
        'sales' => DB::table('users')->where('role', 'sales')->orderBy('name')->get(),
        'akses' => DB::table('ksp_sales_akses')->get()->groupBy('user_id'),
        'varian' => Sales::semuaVarian(),
        'area' => DB::table('ksp_customer')->whereNotNull('area')->distinct()->orderBy('area')->pluck('area'),
    ]);
});

Route::post('/kelola-sales/{id?}', function (Request $r, ?int $id = null) {
    $d = $r->validate(($id ? [] : [
        'name' => 'required|max:255', 'email' => 'required|email|unique:users,email', 'password' => 'required|min:8',
    ]) + ['varian' => 'array', 'area' => 'array']);

    DB::transaction(function () use ($d, &$id) {
        if ($id) {
            abort_unless(DB::table('users')->where('id', $id)->where('role', 'sales')->exists(), 404);
        } else {
            $id = DB::table('users')->insertGetId([
                'name' => $d['name'], 'email' => $d['email'], 'password' => Hash::make($d['password']),
                'role' => 'sales', 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        DB::table('ksp_sales_akses')->where('user_id', $id)->delete();
        foreach (['varian', 'area'] as $tipe) {
            foreach ($d[$tipe] ?? [] as $nilai) {
                DB::table('ksp_sales_akses')->insert(['user_id' => $id, 'tipe' => $tipe, 'nilai' => $nilai]);
            }
        }
    });

    return back()->with('pesan', 'Sales tersimpan.');
})->whereNumber('id');

// ---------- Customer: pemegang sales dan checkbox produk (admin) ----------
Route::get('/customer-produk', function (Request $r) {
    return view('posksp.customer-produk', [
        'customer' => DB::table('ksp_customer')->when($r->query('cari'), fn ($q, $v) => $q->where('nama', 'like', "%$v%"))
            ->orderBy('nama')->simplePaginate(20)->withQueryString(),
        'pilih' => DB::table('ksp_customer_varian')->get()->groupBy('kode_customer'),
        'sales' => DB::table('users')->where('role', 'sales')->orderBy('name')->get(),
        'area' => DB::table('ksp_sales_akses')->where('tipe', 'area')->get()->groupBy('user_id'),
        'varian' => Sales::semuaVarian(),
    ]);
});

Route::post('/customer-produk/{id}', function (Request $r, int $id) {
    $d = $r->validate(['sales_id' => 'nullable|integer', 'varian' => 'array']);
    $c = DB::table('ksp_customer')->find($id) ?? abort(404);
    DB::transaction(function () use ($d, $c) {
        DB::table('ksp_customer')->where('id', $c->id)->update(['sales_id' => $d['sales_id'] ?? null]);
        DB::table('ksp_customer_varian')->where('kode_customer', $c->kode)->delete();
        foreach ($d['varian'] ?? [] as $v) {
            DB::table('ksp_customer_varian')->insert(['kode_customer' => $c->kode, 'varian' => $v]);
        }
    });

    return back()->with('pesan', 'Customer tersimpan.');
})->whereNumber('id');

// ---------- Penerimaan barang: cek stok dulu ----------
Route::get('/persediaan-penerimaan-barang', function (Request $r) {
    $w = $r->query('warehouse');
    $k = $r->query('kode');
    $cek = null;
    if ($w && $k) {
        $stok = (float) DB::table('ksp_stok')->where('warehouse', $w)->where('kode', $k)->sum('stok');
        $butuh = (float) DB::table('ksp_ro')->where('warehouse', $w)->where('kode_barang', $k)->where('status', 'Open')->sum('qty');
        $cek = ['warehouse' => $w, 'kode' => $k, 'stok' => $stok, 'butuh' => $butuh, 'saran' => max(0, $butuh - $stok)];
    }

    return view('posksp.penerimaan', [
        'cek' => $cek,
        'warehouse' => DB::table('ksp_warehouse')->orderBy('nama')->pluck('nama'),
        'barang' => DB::table('ksp_barang')->orderBy('nama')->get(['kode', 'nama']),
        'riwayat' => DB::table('ksp_transaksi')->where('jenis', 'persediaan-penerimaan-barang')->orderByDesc('id')->limit(30)->get(),
    ]);
});

Route::post('/penerimaan', function (Request $r) {
    $d = $r->validate([
        'warehouse' => 'required|exists:ksp_warehouse,nama', 'kode' => 'required|exists:ksp_barang,kode',
        'suplier' => 'required|max:255', 'qty' => 'required|numeric|gt:0|max:1000000',
    ]);
    $stok = (float) DB::table('ksp_stok')->where('warehouse', $d['warehouse'])->where('kode', $d['kode'])->sum('stok');
    $butuh = (float) DB::table('ksp_ro')->where('warehouse', $d['warehouse'])->where('kode_barang', $d['kode'])->where('status', 'Open')->sum('qty');
    $po = DB::table('ksp_po')->where('warehouse', $d['warehouse'])->where('kode', $d['kode'])->where('status', 'Disetujui');
    if ($d['qty'] > max(0, $butuh - $stok, (float) (clone $po)->sum('qty')) && ! $r->boolean('lebih')) {
        return back()->withInput()->withErrors(['qty' => 'Jumlah melebihi kebutuhan. Centang "Tetap terima" jika memang benar.']);
    }
    $b = DB::table('ksp_barang')->where('kode', $d['kode'])->first();
    DB::transaction(function () use ($d, $b, $po) {
        // PO selesai jika jumlah diterima mencukupi
        (clone $po)->where('qty', '<=', $d['qty'])->update(['status' => 'Diterima', 'updated_at' => now()]);
        $s = DB::table('ksp_stok')->where('warehouse', $d['warehouse'])->where('kode', $b->kode)->first();
        if ($s) {
            DB::table('ksp_stok')->where('id', $s->id)->increment('stok', $d['qty']);
        } else {
            DB::table('ksp_stok')->insert(['warehouse' => $d['warehouse'], 'kode' => $b->kode, 'nama' => $b->nama, 'stok' => $d['qty'], 'created_at' => now(), 'updated_at' => now()]);
        }
        DB::table('ksp_transaksi')->insert([
            'jenis' => 'persediaan-penerimaan-barang', 'tanggal' => now('Asia/Jakarta')->toDateString(), 'pihak' => $d['suplier'],
            'keterangan' => $b->nama.' di '.$d['warehouse'], 'varian' => $b->varian, 'qty' => $d['qty'], 'created_at' => now(), 'updated_at' => now(),
        ]);
    });

    return redirect('/posksp/persediaan-penerimaan-barang')->with('pesan', 'Barang diterima, stok bertambah.');
});
