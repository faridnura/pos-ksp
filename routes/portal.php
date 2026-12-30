<?php
use App\Support\{Portal, Sales};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Storage};
use Illuminate\Support\Facades\Route;

$hariIni = fn () => now('Asia/Jakarta')->toDateString();
$stempel = fn () => ['created_at' => now(), 'updated_at' => now()];
$wajibSales = fn () => abort_unless(Sales::aktif(), 403);

Route::get('/s/{p?}', function (Request $r, string $p = 'beranda') use ($wajibSales) {
    $wajibSales(); $uid = Auth::id();
    $faktur = Portal::faktur($uid);
    $d = ['p' => $p, 'faktur' => $faktur, 'customer' => Sales::customer()->orderBy('nama')->get(), 'varian' => DB::table('ksp_sales_akses')->where('user_id', $uid)->where('tipe', 'varian')->pluck('nilai'), 'warehouse' => DB::table('ksp_warehouse')->orderBy('nama')->pluck('nama')];
    $saring = function ($q, array $kolom) use ($r) {
        foreach ($kolom as $param => $k) $q->when($r->query($param), fn ($q, $v) => $q->where($k, $v));
        return $q->when($r->query('dari'), fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))->when($r->query('sampai'), fn ($q, $v) => $q->whereDate('tanggal', '<=', $v));
    };
    if ($p === 'beranda') {
        $minggu = $r->query('periode') === 'minggu'; $now = now('Asia/Jakarta');
        $d['riwayat'] = collect(range(5, 0))->map(function ($i) use ($uid, $minggu, $now) {
            $x = $minggu ? $now->copy()->subWeeks($i) : $now->copy()->subMonthsNoOverflow($i);
            $a = $minggu ? $x->copy()->startOfWeek() : $x->copy()->startOfMonth(); $b = $minggu ? $x->copy()->endOfWeek() : $x->copy()->endOfMonth();
            return Portal::capaian($uid, $a, $b) + ['label' => $minggu ? $a->format('d/m') : $a->format('m/Y')];
        });
    }
    if ($p === 'ro') {
        $d['data'] = $saring(DB::table('ksp_ro')->where('user_id', $uid), ['status' => 'status', 'customer' => 'kode_customer', 'warehouse' => 'warehouse', 'varian' => 'varian'])->orderByDesc('id')->get();
        $d['barang'] = DB::table('ksp_barang')->whereIn('varian', $d['varian'])->orderBy('nama')->get();
    }
    if ($p === 'customer') $d['pilih'] = DB::table('ksp_customer_varian')->whereIn('kode_customer', $d['customer']->pluck('kode'))->get()->groupBy('kode_customer');
    if ($p === 'pembayaran') $d['data'] = DB::table('ksp_pembayaran')->where('user_id', $uid)->orderByDesc('id')->get();
    if ($p === 'retur') {
        $d['data'] = DB::table('ksp_retur')->where('user_id', $uid)->orderByDesc('id')->get();
        $d['item'] = DB::table('ksp_faktur_item')->whereIn('faktur_id', $faktur->pluck('id'))->get();
    }
    if ($p === 'target') $d['data'] = DB::table('ksp_target')->where('user_id', $uid)->orderByDesc('mulai')->get()->each(function ($t) use ($uid) {
        // Realisasi mengikuti area dan varian target (kotor, sebelum retur)
        $t->real = DB::table('ksp_faktur as f')->join('ksp_faktur_item as i', 'i.faktur_id', '=', 'f.id')->join('ksp_customer as c', 'c.kode', '=', 'f.kode_customer')
            ->where('f.sales_id', $uid)->whereBetween('f.tanggal', [$t->mulai, $t->selesai])->when($t->area, fn ($q, $v) => $q->where('c.area', $v))->when($t->varian, fn ($q, $v) => $q->where('i.varian', $v))->sum(DB::raw('i.qty * i.harga'));
    });
    if ($p === 'penjualan') $d['data'] = $saring(DB::table('ksp_faktur as f')->join('ksp_faktur_item as i', 'i.faktur_id', '=', 'f.id')->join('ksp_customer as c', 'c.kode', '=', 'f.kode_customer')->where('f.sales_id', $uid),
        ['customer' => 'f.kode_customer', 'area' => 'c.area', 'warehouse' => 'f.warehouse', 'varian' => 'i.varian'])->orderByDesc('f.tanggal')->get(['f.tanggal', 'f.nomor', 'f.nama_customer', 'c.area', 'f.warehouse', 'i.nama', 'i.varian', 'i.qty', 'i.harga']);
    if ($p === 'ro') { $d['boleh'] = $d['customer']->mapWithKeys(fn ($c) => [$c->kode => Sales::varianToko($c->kode)]); }
    if ($p === 'warehouse') $d['data'] = DB::table('ksp_stok as s')->join('ksp_barang as b', 'b.kode', '=', 's.kode')->whereIn('b.varian', $d['varian'])
        ->when($r->query('warehouse'), fn ($q, $v) => $q->where('s.warehouse', $v))->groupBy('s.warehouse', 'b.nama', 'b.varian')->orderBy('s.warehouse')->selectRaw('s.warehouse, b.nama, b.varian, sum(s.stok) stok')->get();
    if ($p === 'varian') {
        $toko = $d['customer']->firstWhere('kode', $r->query('customer'));
        $d['data'] = DB::table('ksp_barang')->whereIn('varian', $toko ? Sales::varianToko($toko->kode) : $d['varian']->all())->orderBy('varian')->orderBy('nama')->get();
    }
    if ($p === 'rekap') $d['data'] = rekapPenjualan($r, $uid);
    abort_unless(in_array($p, ['warehouse', 'varian', 'rekap', 'ro', 'customer', 'pembayaran', 'retur', 'target', 'faktur', 'piutang', 'penjualan']), 404);
    return view('posksp.portal', $d);
});

Route::post('/s/ro', function (Request $r) use ($wajibSales, $hariIni, $stempel) {
    $wajibSales();
    $d = $r->validate(['warehouse' => 'required|exists:ksp_warehouse,nama', 'kode_customer' => 'required', 'item' => 'required|array', 'item.*.kode' => 'nullable|exists:ksp_barang,kode', 'item.*.qty' => 'nullable|required_with:item.*.kode|numeric|gt:0|max:1000000', 'item.*.harga' => 'nullable|required_with:item.*.kode|numeric|gt:0|max:1000000000']);
    $c = Sales::customer()->where('kode', $d['kode_customer'])->first() ?? abort(403);
    $item = collect($d['item'])->filter(fn ($i) => ! empty($i['kode']));
    if ($item->isEmpty()) return back()->withErrors(['item' => 'Isi minimal satu barang.']);
    $boleh = Sales::varianToko($c->kode); $no = 'RO-'.now()->format('ymdHis').'-'.Auth::id();
    $baris = $item->map(function ($i) use ($boleh, $d, $c, $no, $hariIni, $stempel) {
        $b = DB::table('ksp_barang')->where('kode', $i['kode'])->first();
        if (! in_array($b->varian, $boleh)) throw \Illuminate\Validation\ValidationException::withMessages(['item' => "{$b->nama} tidak tersedia untuk toko ini."]);
        return ['no_ro' => $no, 'user_id' => Auth::id(), 'tanggal' => $hariIni(), 'warehouse' => $d['warehouse'], 'kode_customer' => $c->kode, 'nama_customer' => $c->nama, 'kode_barang' => $b->kode, 'barang' => $b->nama, 'varian' => $b->varian, 'qty' => $i['qty'], 'harga' => $i['harga']] + $stempel();
    });
    DB::table('ksp_ro')->insert($baris->values()->all());
    return back()->with('pesan', "$no terkirim ke Admin Sales.");
});

Route::post('/s/customer/{kode}', function (Request $r, string $kode) use ($wajibSales) {
    $wajibSales(); abort_unless(Sales::customer()->where('kode', $kode)->exists(), 403);
    $milik = DB::table('ksp_sales_akses')->where('user_id', Auth::id())->where('tipe', 'varian')->pluck('nilai')->all();
    DB::table('ksp_customer_varian')->where('kode_customer', $kode)->whereIn('varian', $milik)->delete();
    foreach (array_intersect((array) $r->input('varian', []), $milik) as $v) DB::table('ksp_customer_varian')->insert(['kode_customer' => $kode, 'varian' => $v]);
    return back()->with('pesan', 'Produk customer tersimpan.');
});

Route::post('/s/pembayaran', function (Request $r) use ($wajibSales, $hariIni, $stempel) {
    $wajibSales();
    $d = $r->validate(['faktur_id' => 'required|integer', 'tanggal' => 'required|date|before_or_equal:today', 'nominal' => 'required|numeric|gt:0', 'metode' => 'required|in:Tunai,Transfer,Giro', 'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096']);
    $f = Portal::faktur(Auth::id())->firstWhere('id', $d['faktur_id']) ?? abort(403);
    $antre = DB::table('ksp_pembayaran')->where('faktur_id', $f->id)->where('status', 'Menunggu')->sum('nominal');
    if ($d['nominal'] > $f->sisa - $antre) return back()->withInput()->withErrors(['nominal' => 'Melebihi sisa tagihan (dikurangi yang menunggu verifikasi).']);
    $d['bukti'] = $r->file('bukti')?->store('bukti', 'local');
    DB::table('ksp_pembayaran')->insert($d + ['user_id' => Auth::id()] + $stempel());
    return back()->with('pesan', 'Pembayaran menunggu verifikasi.');
});

Route::post('/s/retur', function (Request $r) use ($wajibSales, $hariIni, $stempel) {
    $wajibSales();
    $d = $r->validate(['item_id' => 'required|integer', 'qty' => 'required|numeric|gt:0', 'alasan' => 'required|max:255']);
    $i = DB::table('ksp_faktur_item')->find($d['item_id']) ?? abort(404);
    abort_unless(DB::table('ksp_faktur')->where('id', $i->faktur_id)->where('sales_id', Auth::id())->exists(), 403);
    $sudah = DB::table('ksp_retur')->where('item_id', $i->id)->where('status', '!=', 'Ditolak')->sum('qty');
    if ($d['qty'] > $i->qty - $sudah) return back()->withErrors(['qty' => 'Jumlah retur melebihi yang bisa diretur.']);
    DB::table('ksp_retur')->insert($d + ['user_id' => Auth::id(), 'tanggal' => $hariIni(), 'faktur_id' => $i->faktur_id, 'barang' => $i->nama, 'varian' => $i->varian, 'nilai' => $d['qty'] * $i->harga] + $stempel());
    return back()->with('pesan', 'Retur diajukan.');
});

Route::get('/s-bukti/{id}', function (int $id) {
    $b = DB::table('ksp_pembayaran')->find($id) ?? abort(404);
    abort_if(! $b->bukti || (Sales::aktif() && $b->user_id != Auth::id()), 404);
    return Storage::disk('local')->response($b->bukti);
});

// ---------- Sisi Admin Sales (akun sales ditolak oleh BatasiSales) ----------
Route::get('/verifikasi', fn () => view('posksp.portal', ['p' => 'verifikasi',
    'bayar' => DB::table('ksp_pembayaran')->where('status', 'Menunggu')->get(), 'retur' => DB::table('ksp_retur')->where('status', 'Menunggu')->get(),
    'ro' => DB::table('ksp_ro')->where('status', 'Open')->get()->groupBy(fn ($x) => $x->no_ro ?? 'ID-'.$x->id)]));

Route::post('/verifikasi/ro', function (Request $r) {
    $d = $r->validate(['id' => 'required|array', 'aksi' => 'required|in:Dikirim,Ditolak', 'no_sj' => 'nullable|required_if:aksi,Dikirim|max:50', 'nomor' => 'nullable|required_if:aksi,Dikirim|exists:ksp_faktur,nomor']);
    $q = DB::table('ksp_ro')->whereIn('id', $d['id'])->where('status', 'Open');
    $f = DB::table('ksp_faktur')->where('nomor', $d['nomor'] ?? null)->first();
    if ($d['aksi'] === 'Dikirim' && (clone $q)->where('kode_customer', '!=', $f->kode_customer)->exists()) return back()->withErrors(['nomor' => 'Faktur milik customer lain.']);
    $q->update(['status' => $d['aksi'], 'no_sj' => $d['no_sj'] ?? null, 'faktur_id' => $f?->id, 'updated_at' => now()]);
    return back()->with('pesan', 'RO diproses.');
});

Route::post('/verifikasi/{jenis}/{id}', function (Request $r, string $jenis, int $id) {
    $status = $r->validate(['status' => 'required|in:Disetujui,Ditolak'])['status'];
    DB::transaction(function () use ($jenis, $id, $status) {
        $t = "ksp_$jenis";
        $x = DB::table($t)->where('id', $id)->where('status', 'Menunggu')->lockForUpdate()->first();
        if (! $x) return;
        $f = Portal::faktur()->firstWhere('id', $x->faktur_id);
        DB::table($t)->where('id', $id)->update(['status' => $status, 'updated_at' => now()]);
        if ($status !== 'Disetujui') return;
        $nilai = $jenis === 'pembayaran' ? $x->nominal : $x->nilai;
        $potong = min($nilai, $f->sisa);
        if ($p = DB::table('ksp_piutang')->where('kode', $f->kode_customer)->first()) {
            $l = min($potong, $p->lancar);
            DB::table('ksp_piutang')->where('id', $p->id)->update(['lancar' => $p->lancar - $l, 'macet' => max(0, $p->macet - ($potong - $l))]);
        }
        if ($nilai > $potong) {
            DB::table('ksp_saldo_customer')->insertOrIgnore(['kode_customer' => $f->kode_customer, 'saldo' => 0]);
            DB::table('ksp_saldo_customer')->where('kode_customer', $f->kode_customer)->increment('saldo', $nilai - $potong);
        }
        if ($jenis === 'retur') {
            $kode = DB::table('ksp_barang')->where('nama', $x->barang)->value('kode');
            $s = DB::table('ksp_stok')->where('warehouse', $f->warehouse)->where('kode', $kode)->first();
            $s ? DB::table('ksp_stok')->where('id', $s->id)->increment('stok', $x->qty)
               : DB::table('ksp_stok')->insert(['warehouse' => $f->warehouse, 'kode' => $kode, 'nama' => $x->barang, 'stok' => $x->qty]);
        }
    });
    return back()->with('pesan', 'Status diperbarui.');
})->whereIn('jenis', ['pembayaran', 'retur'])->whereNumber('id');

// ---------- Profil dan pengaturan akun (sales dan admin) ----------
Route::get('/akun-saya', function (Request $r) {
    if (! $r->has('foto')) return view('posksp.portal', ['p' => 'akun']);
    $foto = Auth::user()->foto ?? abort(404);
    return Storage::disk('local')->response($foto);
});

Route::post('/akun-saya', function (Request $r) {
    $u = Auth::user();
    $perluSandi = $r->filled('password') || $r->input('email') !== $u->email;
    $d = $r->validate([
        'name' => 'required|max:255',
        'email' => 'required|email|max:255|unique:users,email,'.$u->id,
        'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'password_lama' => $perluSandi ? 'required|current_password' : 'nullable',
        'password' => 'nullable|min:8|confirmed',
    ]);
    $baru = ['name' => $d['name'], 'email' => $d['email'], 'updated_at' => now()];
    if ($r->filled('password')) $baru['password'] = \Illuminate\Support\Facades\Hash::make($d['password']);
    if ($r->hasFile('foto')) {
        $baru['foto'] = $r->file('foto')->store('foto', 'local');
        if ($u->foto) Storage::disk('local')->delete($u->foto);
    }
    DB::table('users')->where('id', $u->id)->update($baru);
    return back()->with('pesan', 'Profil tersimpan.');
});

// ---------- Rekap, surat jalan, supplier, target ----------
if (! function_exists('rekapPenjualan')) {
function rekapPenjualan(Request $r, ?int $uid = null) {
    return DB::table('ksp_faktur as f')->join('ksp_faktur_item as i', 'i.faktur_id', '=', 'f.id')->join('ksp_customer as c', 'c.kode', '=', 'f.kode_customer')->leftJoin('users as u', 'u.id', '=', 'f.sales_id')
        ->when($uid, fn ($q) => $q->where('f.sales_id', $uid))->when($r->query('dari'), fn ($q, $v) => $q->whereDate('f.tanggal', '>=', $v))->when($r->query('sampai'), fn ($q, $v) => $q->whereDate('f.tanggal', '<=', $v))
        ->groupBy('u.name', 'i.varian', 'c.area')->orderBy('u.name')->orderBy('i.varian')->selectRaw('u.name sales, i.varian, c.area, sum(i.qty) qty, sum(i.qty * i.harga) nilai')->get();
}
}

Route::get('/rekap', fn (Request $r) => view('posksp.portal', ['p' => 'rekap', 'data' => rekapPenjualan($r)]));

Route::get('/s/sj/{no}', function (string $no) {
    $baris = DB::table('ksp_ro')->where('no_ro', $no)->where('status', 'Dikirim')->when(Sales::aktif(), fn ($q) => $q->where('user_id', Auth::id()))->get();
    abort_if($baris->isEmpty(), 404);
    return view('posksp.portal', ['p' => 'sj', 'data' => $baris]);
});

Route::get('/supplier', fn () => view('posksp.portal', ['p' => 'supplier', 'data' => DB::table('ksp_supplier')->orderBy('nama')->get()]));
Route::post('/supplier', function (Request $r) {
    DB::table('ksp_supplier')->insert($r->validate(['kode' => 'required|max:50|unique:ksp_supplier,kode', 'nama' => 'required|max:255', 'alamat' => 'nullable|max:255', 'telp' => 'nullable|max:30']) + ['created_at' => now(), 'updated_at' => now()]);
    return back()->with('pesan', 'Supplier tersimpan.');
});

Route::get('/target-sales', function (Request $r) {
    $tahun = (int) $r->query('tahun', now('Asia/Jakarta')->year);
    return view('posksp.portal', ['p' => 'kelolatarget', 'tahun' => $tahun,
        'data' => DB::table('ksp_target as t')->join('users as u', 'u.id', '=', 't.user_id')->whereYear('t.mulai', $tahun)->orderByDesc('t.mulai')->get(['t.*', 'u.name']),
        'sales' => DB::table('users')->where('role', 'sales')->orderBy('name')->pluck('name', 'id')]);
});
Route::post('/target-sales', function (Request $r) {
    $d = $r->validate(['user_id' => 'required|exists:users,id', 'mulai' => 'required|date', 'selesai' => 'required|date|after_or_equal:mulai', 'area' => 'nullable|max:255', 'varian' => 'nullable|max:255', 'nilai' => 'required|numeric|gt:0']);
    DB::table('ksp_target')->insert($d + ['created_at' => now(), 'updated_at' => now()]);
    return back()->with('pesan', 'Target tersimpan.');
});
