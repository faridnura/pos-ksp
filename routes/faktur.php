<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/penjualan-faktur-penjualan', function () {
    return view('posksp.faktur', [
        'customer' => \App\Support\Sales::customer()->orderBy('nama')->get(),
        'barang' => DB::table('ksp_barang')->orderBy('nama')->get(),
        'warehouse' => DB::table('ksp_warehouse')->orderBy('nama')->pluck('nama'),
        'saldo' => DB::table('ksp_saldo_customer')->pluck('saldo', 'kode_customer'),
        'daftar' => DB::table('ksp_faktur')->when(\App\Support\Sales::aktif(), fn ($q) => $q->where('sales_id', auth()->id()))->orderByDesc('id')->limit(50)->get(),
    ]);
});

Route::post('/faktur', function (Request $request) {
    $d = $request->validate([
        'tanggal' => 'required|date',
        'kode_customer' => 'required|exists:ksp_customer,kode',
        'pembayaran' => 'required|in:Tunai,Tempo',
        'jatuh_tempo' => 'nullable|required_if:pembayaran,Tempo|date|after_or_equal:tanggal',
        'item' => 'required|array|min:1',
        'item.*.nama' => 'required|string|exists:ksp_barang,nama',
        'warehouse' => 'required|exists:ksp_warehouse,nama',
        'bayar' => 'nullable|numeric|min:0|max:999999999999',
        'item.*.qty' => 'required|numeric|gt:0|max:1000000',
        'item.*.harga' => 'required|numeric|gt:0|max:1000000000',
    ]);
    $total = collect($d['item'])->sum(fn ($i) => $i['qty'] * $i['harga']);
    $customer = DB::table('ksp_customer')->where('kode', $d['kode_customer'])->first();
    $tempo = $d['pembayaran'] === 'Tempo';
    if (\App\Support\Sales::aktif()) {
        abort_unless($customer->sales_id == auth()->id(), 403);
        $boleh = \App\Support\Sales::varianToko($customer->kode);
        foreach ($d['item'] as $i) {
            if (! in_array(DB::table('ksp_barang')->where('nama', $i['nama'])->value('varian'), $boleh)) {
                return back()->withInput()->withErrors(['item' => $i['nama'].' tidak termasuk produk toko ini.']);
            }
        }
    }

    if ($tempo && ! $request->boolean('lewati')) {
        $limit = (float) DB::table('ksp_limit')->orderByDesc('tanggal')->value('limit_piutang');
        $piutang = (float) DB::table('ksp_piutang')->where('kode', $customer->kode)->selectRaw('sum(lancar + macet + pinjaman) t')->value('t');
        // Yang menjadi piutang hanya sisa setelah saldo dan uang muka
        $baru = max(0, $total - (float) DB::table('ksp_saldo_customer')->where('kode_customer', $customer->kode)->value('saldo') - (float) ($d['bayar'] ?? 0));
        if ($limit > 0 && $piutang + $baru > $limit) {
            return back()->withInput()->withErrors(['limit' => 'Lewat limit piutang Rp '.number_format($piutang + $baru - $limit, 0, ',', '.').'. Centang "Tetap simpan" jika sudah disetujui.']);
        }
    }

    $id = DB::transaction(function () use ($d, $total, $customer, $tempo) {
        $saldoAwal = (float) DB::table('ksp_saldo_customer')->where('kode_customer', $customer->kode)->lockForUpdate()->value('saldo');
        $dipakai = min($saldoAwal, $total);
        $tagihan = round($total - $dipakai, 2);
        // Tunai dengan kolom bayar kosong dianggap uang pas
        $bayar = (float) ($d['bayar'] ?? ($tempo ? 0 : $tagihan));
        if (! $tempo && $bayar < $tagihan) {
            throw \Illuminate\Validation\ValidationException::withMessages(['bayar' => 'Uang kurang. Tagihan Rp '.number_format($tagihan, 0, ',', '.').', atau pilih Tempo.']);
        }
        $saldoAkhir = $saldoAwal - $dipakai + max(0, $bayar - $tagihan);

        foreach (collect($d['item'])->groupBy('nama') as $nama => $baris) {
            $kode = DB::table('ksp_barang')->where('nama', $nama)->value('kode');
            $stok = DB::table('ksp_stok')->where('warehouse', $d['warehouse'])->where('kode', $kode)->lockForUpdate()->get();
            $sisa = (float) $baris->sum('qty');
            if ($sisa > $stok->sum('stok')) {
                throw \Illuminate\Validation\ValidationException::withMessages(['item' => "Stok $nama di {$d['warehouse']} tinggal ".(float) $stok->sum('stok').'.']);
            }
            foreach ($stok as $s) {
                $ambil = min($sisa, max(0, (float) $s->stok));
                if ($ambil > 0) {
                    DB::table('ksp_stok')->where('id', $s->id)->decrement('stok', $ambil);
                    $sisa -= $ambil;
                }
            }
        }
        DB::table('ksp_saldo_customer')->updateOrInsert(['kode_customer' => $customer->kode], ['saldo' => $saldoAkhir]);
        $id = DB::table('ksp_faktur')->insertGetId([
            'tanggal' => $d['tanggal'], 'kode_customer' => $customer->kode, 'nama_customer' => $customer->nama,
            'pembayaran' => $d['pembayaran'], 'jatuh_tempo' => $tempo ? $d['jatuh_tempo'] : null,
            'warehouse' => $d['warehouse'], 'saldo_awal' => $saldoAwal, 'saldo_dipakai' => $dipakai, 'bayar' => $bayar, 'saldo_akhir' => $saldoAkhir,
            'total' => $total, 'sales_id' => $customer->sales_id, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('ksp_faktur')->where('id', $id)->update(['nomor' => 'FK-'.date('Ymd', strtotime($d['tanggal'])).'-'.str_pad($id, 4, '0', STR_PAD_LEFT)]);
        foreach ($d['item'] as $i) {
            DB::table('ksp_faktur_item')->insert(['faktur_id' => $id, 'nama' => $i['nama'], 'varian' => DB::table('ksp_barang')->where('nama', $i['nama'])->value('varian'), 'qty' => $i['qty'], 'harga' => $i['harga']]);
        }
        $utang = round($tagihan - $bayar, 2);
        if ($tempo && $utang > 0) {
            $p = DB::table('ksp_piutang')->where('kode', $customer->kode)->first();
            if ($p) {
                DB::table('ksp_piutang')->where('id', $p->id)->increment('lancar', $utang);
            } else {
                DB::table('ksp_piutang')->insert(['kode' => $customer->kode, 'nama' => $customer->nama, 'lancar' => $utang, 'created_at' => now(), 'updated_at' => now()]);
            }
        }

        return $id;
    });
    \App\Support\Stok::buatDrafPo();

    return redirect("/posksp/faktur/$id")->with('pesan', 'Faktur tersimpan.');
});

Route::get('/faktur/{id}', function (int $id) {
    return view('posksp.faktur-cetak', [
        'f' => tap(DB::table('ksp_faktur')->find($id) ?? abort(404), fn ($f) => abort_if(\App\Support\Sales::aktif() && $f->sales_id != auth()->id(), 403)),
        'item' => DB::table('ksp_faktur_item')->where('faktur_id', $id)->get(),
    ]);
})->whereNumber('id');
